<?php

declare(strict_types=1);

namespace App\Services\Accounting;

use App\Models\ContractTracker;
use App\Repositories\ContractTrackerRepository;
use App\Repositories\ExpenseRepository;
use App\Repositories\InstallmentRepository;
use App\Repositories\RevenueRepository;
use App\Repositories\TreasuryRepository;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\JsonResponse;
use Yajra\DataTables\DataTables;

class AccountingDashboardService
{
    public function __construct(
        protected TreasuryRepository $treasuryRepository,
        protected ContractTrackerRepository $contractTrackerRepository,
        protected InstallmentRepository $installmentRepository,
        protected RevenueRepository $revenueRepository,
        protected ExpenseRepository $expenseRepository
    ) {}

    /**
     * @return array<string, mixed>
     */
    public function getLiveStats(): array
    {
        $treasuries = $this->treasuryRepository->getAllActive();

        $egpTotal = (float) $treasuries->where('currency', 'EGP')->sum('balance');
        $eurTotal = (float) $treasuries->where('currency', 'EUR')->sum('balance');
        $overdueStats = $this->installmentRepository->getOverdueStats();

        return [
            'egp_total' => $egpTotal,
            'eur_total' => $eurTotal,
            'overdue_count' => $overdueStats['count'],
            'overdue_sum_eur' => $overdueStats['sum_eur'],
            'active_contracts_count' => $this->contractTrackerRepository->countActive(),
            'treasuries' => $treasuries,
        ];
    }

    /**
     * @param  array<string, mixed>  $filters
     * @return array<string, mixed>
     */
    public function getFinancialSummary(array $filters = []): array
    {
        $period = (string) ($filters['period'] ?? 'year');
        $calculationMode = (string) ($filters['calculation_mode'] ?? 'collected_actual');
        [$startDate, $endDate] = $this->resolveDateRange($period, $filters);

        $revenueSummary = $this->revenueRepository->getSummaryByDateRange($startDate, $endDate);
        $expenseSummary = $this->expenseRepository->getSummaryByDateRange($startDate, $endDate);

        $totalContractsEur = $calculationMode === 'total_contract_value'
            ? $this->contractTrackerRepository->sumTotalPriceByDateRange($startDate, $endDate)
            : 0.0;

        $revenuesEgp = $revenueSummary['revenues_egp'];
        $revenuesEur = $revenueSummary['revenues_eur'];
        $revenuesEurEquivalent = $revenueSummary['revenues_eur_equivalent'];
        $expensesEgp = $expenseSummary['expenses_egp'];
        $expensesEur = $expenseSummary['expenses_eur'];

        return [
            'period' => $period,
            'calculation_mode' => $calculationMode,
            'start_date' => $startDate,
            'end_date' => $endDate,
            'revenues_egp' => $revenuesEgp,
            'revenues_eur' => $revenuesEur,
            'revenues_eur_equivalent' => $revenuesEurEquivalent,
            'expenses_egp' => $expensesEgp,
            'expenses_eur' => $expensesEur,
            'total_contracts_eur' => $totalContractsEur,
            'net_profit_egp' => $revenuesEgp - $expensesEgp,
            'net_profit_eur' => ($calculationMode === 'total_contract_value' ? $totalContractsEur : $revenuesEur) - $expensesEur,
            'net_profit_eur_equivalent' => ($calculationMode === 'total_contract_value' ? $totalContractsEur : $revenuesEurEquivalent) - $expensesEur,
        ];
    }

    /**
     * @param  array<string, mixed>  $filters
     * @return array{0: ?string, 1: ?string}
     */
    private function resolveDateRange(string $period, array $filters): array
    {
        return match ($period) {
            'today' => [now()->startOfDay()->toDateString(), now()->endOfDay()->toDateString()],
            'week' => [now()->startOfWeek()->toDateString(), now()->endOfWeek()->toDateString()],
            'month' => [now()->startOfMonth()->toDateString(), now()->endOfMonth()->toDateString()],
            'year' => [now()->startOfYear()->toDateString(), now()->endOfYear()->toDateString()],
            'custom' => [$filters['date_from'] ?? null, $filters['date_to'] ?? null],
            default => [null, null],
        };
    }

    public function getContractsFinancialDataTable(): JsonResponse
    {
        $query = $this->contractTrackerRepository->getFinancialDataTableQuery();

        return DataTables::of($query)
            ->addColumn('code_badge', function (ContractTracker $contract): string {
                return '<span class="badge badge-primary px-2 py-1 font-weight-bold fs-12">'.e($contract->contract_code).'</span>';
            })
            ->addColumn('applicant_name', fn (ContractTracker $contract): string => '<span class="font-weight-bold text-dark fs-13">'.e($contract->applicant_name).'</span>')
            ->addColumn('job_city', function (ContractTracker $contract): string {
                $cityName = $contract->city_name ?? 'إيطاليا';
                $jobTitle = $contract->job_title ?? '';
                $jobDisplay = ($cityName !== '' && str_contains($jobTitle, $cityName))
                    ? $jobTitle
                    : trim($jobTitle.' - '.$cityName, ' -');

                return '<span class="text-muted small">'.e($jobDisplay).'</span>';
            })
            ->addColumn('total_price_formatted', function (ContractTracker $contract): string {
                return '<span class="font-weight-bold text-dark fs-14">'.number_format((float) $contract->total_price_eur, 2).' €</span>';
            })
            ->addColumn('total_collected_formatted', function (ContractTracker $contract): string {
                $collectedEur = (float) $contract->revenues->sum('eur_equivalent');

                return '<span class="font-weight-bold text-success fs-14">'.number_format($collectedEur, 2).' €</span>';
            })
            ->addColumn('remaining_formatted', function (ContractTracker $contract): string {
                $total = (float) $contract->total_price_eur;
                $collectedEur = (float) $contract->revenues->sum('eur_equivalent');
                $remaining = max(0.0, $total - $collectedEur);

                return '<span class="font-weight-bold text-danger fs-14">'.number_format($remaining, 2).' €</span>';
            })
            ->addColumn('progress_bar', function (ContractTracker $contract): string {
                $total = (float) $contract->total_price_eur;
                $collectedEur = (float) $contract->revenues->sum('eur_equivalent');
                $percent = $total > 0 ? min(100, (int) round(($collectedEur / $total) * 100)) : 0;
                $barColor = $percent >= 100 ? 'bg-success' : ($percent >= 50 ? 'bg-info' : 'bg-warning');

                return '<div class="d-flex align-items-center" style="gap:8px;">
                    <div class="progress flex-grow-1" style="height: 10px; border-radius: 5px;">
                        <div class="progress-bar '.$barColor.'" role="progressbar" style="width: '.$percent.'%;" aria-valuenow="'.$percent.'" aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                    <span class="font-weight-bold small text-muted">'.$percent.'%</span>
                </div>';
            })
            ->addColumn('action', function (ContractTracker $contract): string {
                $contractId = $contract->id;
                $contractCode = e($contract->contract_code);
                $applicantName = e($contract->applicant_name);
                $totalPriceEur = (float) $contract->total_price_eur;
                $supplierId = $contract->supplier_id ?? '';
                $supplierCostEur = (float) ($contract->supplier_cost_eur ?? 0);

                return '<div class="btn-group btn-group-sm">
                    <button type="button" class="btn btn-outline-primary show-contract-ledger-btn" data-id="'.$contractId.'" data-code="'.$contractCode.'" data-name="'.$applicantName.'" data-total="'.$totalPriceEur.'" title="كشف الحساب وجدولة الدفعات">
                        <i class="fa fa-list-alt mr-1"></i> كشف الحساب
                    </button>
                    <button type="button" class="btn btn-outline-warning edit-contract-price-btn" data-id="'.$contractId.'" data-name="'.$applicantName.'" data-total="'.$totalPriceEur.'" data-supplier-id="'.$supplierId.'" data-supplier-cost="'.$supplierCostEur.'" title="تعديل سعر العقد والمورد">
                        <i class="fa fa-edit"></i> السعر
                    </button>
                    <button type="button" class="btn btn-outline-success quick-add-revenue-btn" data-contract-id="'.$contractId.'" data-name="'.$applicantName.'" title="تسجيل دفعة مسددة">
                        <i class="fa fa-plus"></i> قبض
                    </button>
                </div>';
            })
            ->escapeColumns([])
            ->make(true);
    }

    /**
     * @return array<string, mixed>
     */
    public function getContractLedgerSummary(ContractTracker $contractTracker): array
    {
        $totalPriceEur = (float) $contractTracker->total_price_eur;
        $collectedEur = (float) $contractTracker->revenues->sum('eur_equivalent');
        $remainingEur = max(0.0, $totalPriceEur - $collectedEur);
        $percent = $totalPriceEur > 0 ? min(100, (int) round(($collectedEur / $totalPriceEur) * 100)) : 0;

        $hasSupplierAllocation = $contractTracker->supplier_id !== null || (float) ($contractTracker->supplier_cost_eur ?? 0) > 0;
        $supplierCostEur = (float) ($contractTracker->supplier_cost_eur ?? 0);
        $supplierPaidEur = $contractTracker->supplier_id
            ? (float) $contractTracker->expenses
                ->where('supplier_id', $contractTracker->supplier_id)
                ->where('currency', 'EUR')
                ->sum('amount')
            : 0.0;
        $supplierRemainingEur = max(0.0, $supplierCostEur - $supplierPaidEur);
        $supplierPercent = $supplierCostEur > 0 ? min(100, (int) round(($supplierPaidEur / $supplierCostEur) * 100)) : 0;

        return [
            'totalPriceEur' => $totalPriceEur,
            'collectedEur' => $collectedEur,
            'remainingEur' => $remainingEur,
            'percent' => $percent,
            'jobDisplay' => $this->formatJobDisplay($contractTracker),
            'hasSupplierAllocation' => $hasSupplierAllocation,
            'supplierCostEur' => $supplierCostEur,
            'supplierPaidEur' => $supplierPaidEur,
            'supplierRemainingEur' => $supplierRemainingEur,
            'supplierPercent' => $supplierPercent,
        ];
    }

    public function getContractLedger(ContractTracker $contractTracker): ContractTracker
    {
        return $this->contractTrackerRepository->loadLedgerRelations($contractTracker);
    }

    /**
     * @param  array<string, mixed>  $data
     */
    /**
     * @return Collection<int, ContractTracker>
     */
    public function getActiveContractsWithFinancials(): Collection
    {
        return $this->contractTrackerRepository->getActiveWithFinancials()
            ->each(function (ContractTracker $contract): void {
                $totalEur = (float) $contract->total_price_eur;
                $collectedEur = (float) $contract->revenues->sum('eur_equivalent');
                $expensesEur = (float) $contract->expenses->where('currency', 'EUR')->sum('amount');

                $contract->setAttribute('job_display', $this->formatJobDisplay($contract));
                $contract->setAttribute('collected_eur', $collectedEur);
                $contract->setAttribute('expenses_eur', $expensesEur);
                $contract->setAttribute('profit_eur', $collectedEur - $expensesEur);
                $contract->setAttribute('collection_percent', $totalEur > 0 ? min(100, (int) round(($collectedEur / $totalEur) * 100)) : 0);
            });
    }

    private function formatJobDisplay(ContractTracker $contract): string
    {
        $cityName = $contract->city_name ?? 'إيطاليا';
        $jobTitle = $contract->job_title ?? '';

        return ($cityName !== '' && str_contains($jobTitle, $cityName))
            ? $jobTitle
            : trim($jobTitle.' - '.$cityName, ' -');
    }
}
