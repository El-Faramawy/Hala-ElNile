<?php

declare(strict_types=1);

namespace App\Services\Accounting;

use App\Models\ProfitDistribution;
use App\Repositories\AdminRepository;
use App\Repositories\ExpenseRepository;
use App\Repositories\ProfitDistributionRepository;
use App\Repositories\TreasuryRepository;
use DomainException;
use Illuminate\Support\Facades\DB;

class ProfitDistributionService
{
    public function __construct(
        protected ProfitDistributionRepository $distributionRepository,
        protected TreasuryRepository $treasuryRepository,
        protected AdminRepository $adminRepository,
        protected ExpenseRepository $expenseRepository
    ) {}

    /**
     * @return array<string, mixed>
     */
    public function getIndexData(?int $selectedYear = null): array
    {
        $currentYear = (int) now()->format('Y');
        $activeYear = $selectedYear ?? $currentYear;

        return [
            'selectedYear' => $selectedYear,
            'activeYear' => $activeYear,
            'availableYears' => $this->distributionRepository->getAvailableYears(),
            'annualSummary' => $this->distributionRepository->getAnnualFinancialSummary($activeYear),
            'distributions' => $this->distributionRepository->getDistributions($selectedYear),
            'treasuries' => $this->treasuryRepository->getAllActive(),
            'admins' => $this->adminRepository->getAllOrdered(),
        ];
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function store(array $data): ProfitDistribution
    {
        return DB::transaction(function () use ($data): ProfitDistribution {
            $treasury = $this->treasuryRepository->findById((int) $data['treasury_id']);
            if ($treasury === null) {
                throw new DomainException('الخزينة المختارة غير موجودة.');
            }

            $validItems = [];
            $totalAmount = 0.0;

            foreach ($data['items'] as $rawItem) {
                $amount = round((float) ($rawItem['amount'] ?? 0), 2);
                if ($amount <= 0) {
                    continue;
                }

                $validItems[] = [
                    'admin_id' => (int) $rawItem['admin_id'],
                    'percentage' => isset($rawItem['percentage']) && $rawItem['percentage'] !== '' ? (float) $rawItem['percentage'] : null,
                    'amount' => $amount,
                    'notes' => $rawItem['notes'] ?? null,
                ];
                $totalAmount += $amount;
            }

            if (empty($validItems)) {
                throw new DomainException('يجب إدخال مبلغ أكبر من صفر لمشرف واحد على الأقل.');
            }

            $expenseTypeId = $this->distributionRepository->getOrCreateProfitExpenseTypeId();
            $currency = $treasury->currency;
            $year = (int) $data['year'];
            $distributionDate = (string) $data['distribution_date'];

            $distribution = $this->distributionRepository->createDistribution([
                'year' => $year,
                'distribution_date' => $distributionDate,
                'treasury_id' => $treasury->id,
                'currency' => $currency,
                'total_amount' => $totalAmount,
                'notes' => $data['notes'] ?? null,
                'created_by' => admin()->id(),
            ]);

            foreach ($validItems as $itemData) {
                $expenseDetails = "توزيع أرباح سنة {$year}";
                if (! empty($itemData['percentage'])) {
                    $expenseDetails .= " ({$itemData['percentage']}%)";
                }

                $expense = $this->expenseRepository->create([
                    'expense_type_id' => $expenseTypeId,
                    'treasury_id' => $treasury->id,
                    'admin_id' => $itemData['admin_id'],
                    'currency' => $currency,
                    'amount' => $itemData['amount'],
                    'other_details' => $expenseDetails,
                    'is_auto' => false,
                    'transaction_date' => $distributionDate,
                    'notes' => $itemData['notes'] ?: ($data['notes'] ?? $expenseDetails),
                ]);

                $this->treasuryRepository->decrementBalance($treasury, $itemData['amount']);

                $this->distributionRepository->createItem([
                    'profit_distribution_id' => $distribution->id,
                    'admin_id' => $itemData['admin_id'],
                    'expense_id' => $expense->id,
                    'percentage' => $itemData['percentage'],
                    'amount' => $itemData['amount'],
                    'notes' => $itemData['notes'],
                ]);
            }

            return $distribution;
        });
    }

    public function delete(ProfitDistribution $profitDistribution): bool
    {
        return DB::transaction(function () use ($profitDistribution): bool {
            $this->distributionRepository->loadDeletionRelations($profitDistribution);
            $treasury = $profitDistribution->treasury;

            foreach ($profitDistribution->items as $item) {
                $expense = $item->expense;
                if ($expense !== null) {
                    if ($treasury !== null) {
                        $this->treasuryRepository->incrementBalance($treasury, (float) $expense->amount);
                    }
                    $this->expenseRepository->delete($expense);
                }
            }

            return $this->distributionRepository->deleteDistribution($profitDistribution);
        });
    }
}
