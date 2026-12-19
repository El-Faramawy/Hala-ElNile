<?php

declare(strict_types=1);

namespace App\Services\Accounting;

use App\Repositories\AccountStatementRepository;
use Carbon\Carbon;

class AccountStatementService
{
    public function __construct(protected AccountStatementRepository $statementRepository) {}

    /**
     * Build simplified contract-grouped account statement data.
     *
     * @param  array<string, mixed>  $filters
     * @return array<string, mixed>
     */
    public function getStatementData(array $filters): array
    {
        $partyType = (string) ($filters['party_type'] ?? 'supplier');
        $suppliers = $this->statementRepository->getAllSuppliers();
        $admins = $this->statementRepository->getAllAdmins();

        $rawSupplierId = $filters['supplier_id'] ?? null;
        $isTotalMode = $partyType === 'supplier' && $rawSupplierId === 'all';

        $supplierId = null;
        if ($partyType === 'supplier' && ! $isTotalMode) {
            if (! empty($rawSupplierId)) {
                $supplierId = (int) $rawSupplierId;
            } elseif (! array_key_exists('supplier_id', $filters)) {
                $supplierId = $suppliers->first()?->id;
            }
        }

        $adminId = ! empty($filters['admin_id']) ? (int) $filters['admin_id'] : null;
        if ($partyType === 'admin' && $adminId === null && ! array_key_exists('admin_id', $filters)) {
            $adminId = $admins->first()?->id;
        }

        $currencyFilter = (string) ($filters['currency'] ?? 'EUR');
        $statusFilter = (string) ($filters['status'] ?? 'all');
        $dateFrom = ! empty($filters['date_from']) ? (string) $filters['date_from'] : null;
        $dateTo = ! empty($filters['date_to']) ? (string) $filters['date_to'] : null;

        $selectedParty = null;
        $selectedPartyName = '';
        $groupedRows = [];

        if ($isTotalMode) {
            $selectedPartyName = 'الإجمالي';
            $groupedRows = $this->buildTotalContractsRows($dateFrom, $dateTo);
        } elseif ($partyType === 'supplier' && $supplierId !== null) {
            $selectedParty = $this->statementRepository->findSupplier($supplierId);
            if ($selectedParty !== null) {
                $selectedPartyName = (string) $selectedParty->name;
                $groupedRows = $this->buildSupplierContractRows($supplierId, $dateFrom, $dateTo);
            }
        } elseif ($partyType === 'admin' && $adminId !== null) {
            $selectedParty = $this->statementRepository->findAdmin($adminId);
            if ($selectedParty !== null) {
                $selectedPartyName = (string) $selectedParty->name;
                $groupedRows = $this->buildAdminRows($adminId, $dateFrom, $dateTo);
            }
        }

        $filteredRows = $this->applyRowFilters($groupedRows, $currencyFilter, $statusFilter);
        $summary = $this->calculateSummary($filteredRows);
        $reportDate = now()->format('Y-m-d');
        $printTitle = $selectedPartyName !== ''
            ? "كشف حساب ({$selectedPartyName}) - ({$reportDate})"
            : 'كشف حساب الموردين والموظفين';

        return [
            'suppliers' => $suppliers,
            'admins' => $admins,
            'partyType' => $partyType,
            'supplierId' => $supplierId,
            'adminId' => $adminId,
            'isTotalMode' => $isTotalMode,
            'selectedParty' => $selectedParty,
            'selectedPartyName' => $selectedPartyName,
            'reportDate' => $reportDate,
            'printTitle' => $printTitle,
            'currencyFilter' => $currencyFilter,
            'statusFilter' => $statusFilter,
            'dateFrom' => $dateFrom,
            'dateTo' => $dateTo,
            'statementRows' => $filteredRows,
            'summary' => $summary,
        ];
    }

    /**
     * Build one row per contract using total_price_eur, supplier_cost_eur, and ALL revenues for contracts within the date filter.
     *
     * @return list<array<string, mixed>>
     */
    private function buildTotalContractsRows(?string $dateFrom, ?string $dateTo): array
    {
        $groups = [];

        foreach ($this->statementRepository->getAllContractsWithPrice() as $contract) {
            $contractDate = $contract->issue_date?->format('Y-m-d')
                ?? $contract->created_at?->format('Y-m-d')
                ?? '';

            if ($contractDate !== '' && ! $this->isDateWithinRange($contractDate, $dateFrom, $dateTo)) {
                continue;
            }

            $key = 'contract_'.$contract->id;
            $subtitleParts = [];
            if (! empty($contract->job_title)) {
                $subtitleParts[] = $contract->job_title;
            }
            if ($contract->supplier !== null) {
                $subtitleParts[] = 'المورد: '.$contract->supplier->name;
            }
            if ($contractDate !== '') {
                $subtitleParts[] = "تاريخ العقد: {$contractDate}";
            }

            $totalPriceEur = (float) $contract->total_price_eur;
            $supplierCostEur = (float) $contract->supplier_cost_eur;

            $groups[$key] = [
                'contract_id' => $contract->id,
                'title' => 'عقد #'.$contract->contract_code.' — '.$contract->applicant_name,
                'subtitle' => implode(' | ', $subtitleParts),
                'date' => $contractDate,
                'due_egp' => 0.0,
                'due_eur' => $totalPriceEur,
                'supplier_cost_eur' => $supplierCostEur,
                'net_profit_eur' => $totalPriceEur - $supplierCostEur,
                'is_supplier_settled' => (bool) $contract->is_supplier_settled,
                'paid_egp' => 0.0,
                'paid_eur' => 0.0,
                'payments' => [],
            ];
        }

        // Attach ALL revenues for the included contracts (so remaining balance is never distorted by date_from/date_to).
        foreach ($this->statementRepository->getAllContractRevenues() as $revenue) {
            $contract = $revenue->contractTracker;
            if ($contract === null) {
                continue;
            }

            $key = 'contract_'.$contract->id;
            if (! isset($groups[$key])) {
                continue;
            }

            $revenueDate = $revenue->transaction_date?->format('Y-m-d')
                ?? $revenue->created_at?->format('Y-m-d')
                ?? now()->format('Y-m-d');
            $currency = $revenue->received_currency ?? 'EGP';
            $amount = (float) $revenue->amount;

            if ($currency === 'EUR') {
                $groups[$key]['paid_eur'] += $amount;
            } else {
                $groups[$key]['paid_egp'] += $amount;
            }

            $description = ! empty($revenue->notes) ? $revenue->notes : 'دفعة محصّلة من العميل';

            $groups[$key]['payments'][] = [
                'amount' => $amount,
                'currency' => $currency,
                'description' => $description,
                'date' => $revenueDate,
                'reference' => 'سند قبض #'.$revenue->id,
                'treasury' => $revenue->treasury?->name ?? '—',
            ];
        }

        return $this->finalizeGroupRows(array_values($groups));
    }

    /**
     * Group supplier statement into one row per contract (filtered by contract date, keeping ALL payments for included contracts).
     *
     * @return list<array<string, mixed>>
     */
    private function buildSupplierContractRows(int $supplierId, ?string $dateFrom, ?string $dateTo): array
    {
        $groups = [];

        foreach ($this->statementRepository->getSupplierContracts($supplierId) as $contract) {
            $contractDate = $contract->issue_date?->format('Y-m-d')
                ?? $contract->created_at?->format('Y-m-d')
                ?? '';

            if ($contractDate !== '' && ! $this->isDateWithinRange($contractDate, $dateFrom, $dateTo)) {
                continue;
            }

            $key = 'contract_'.$contract->id;
            $groups[$key] = [
                'contract_id' => $contract->id,
                'title' => 'عقد #'.$contract->contract_code.' — '.$contract->applicant_name,
                'subtitle' => trim(($contract->job_title ?? '').($contractDate ? " | تاريخ العقد: {$contractDate}" : ''), ' |'),
                'date' => $contractDate,
                'due_egp' => 0.0,
                'due_eur' => (float) $contract->supplier_cost_eur,
                'supplier_cost_eur' => (float) $contract->supplier_cost_eur,
                'net_profit_eur' => 0.0,
                'is_supplier_settled' => (bool) $contract->is_supplier_settled,
                'paid_egp' => 0.0,
                'paid_eur' => 0.0,
                'payments' => [],
            ];
        }

        foreach ($this->statementRepository->getSupplierScheduledExpenses($supplierId) as $scheduledItem) {
            $contract = $scheduledItem->contractTracker;
            $scheduledDate = $scheduledItem->next_due_date?->format('Y-m-d') ?? '';
            $key = $contract ? 'contract_'.$contract->id : 'general_supplier';

            if ($contract && ! isset($groups[$key])) {
                continue;
            }
            if (! $contract && $scheduledDate !== '' && ! $this->isDateWithinRange($scheduledDate, $dateFrom, $dateTo)) {
                continue;
            }

            $currency = $scheduledItem->currency ?? 'EGP';
            $amount = (float) $scheduledItem->amount;

            if (! isset($groups[$key])) {
                $groups[$key] = $this->initGroupRow(
                    'مصروفات ومستحقات عامة (بدون عقد)',
                    'بنود غير مرتبطة بعقد محدد',
                    $scheduledDate
                );
            }

            if ($currency === 'EUR') {
                $groups[$key]['due_eur'] += $amount;
            } else {
                $groups[$key]['due_egp'] += $amount;
            }
        }

        foreach ($this->statementRepository->getSupplierExpenses($supplierId) as $expense) {
            $expenseDate = $expense->transaction_date?->format('Y-m-d')
                ?? $expense->created_at?->format('Y-m-d')
                ?? now()->format('Y-m-d');

            $contract = $expense->contractTracker;
            $key = $contract ? 'contract_'.$contract->id : 'general_supplier';

            // For contract-linked expenses: keep ALL payments if the contract is in the filtered list.
            // For general non-contract expenses: filter by expense date.
            if ($contract) {
                if (! isset($groups[$key])) {
                    continue;
                }
            } elseif (! $this->isDateWithinRange($expenseDate, $dateFrom, $dateTo)) {
                continue;
            }

            $currency = $expense->currency ?? 'EGP';
            $amount = (float) $expense->amount;

            if (! isset($groups[$key])) {
                $groups[$key] = $this->initGroupRow(
                    'مصروفات عامة (بدون عقد)',
                    'دفعات غير مرتبطة بعقد محدد',
                    $expenseDate
                );
            }

            if ($currency === 'EUR') {
                $groups[$key]['paid_eur'] += $amount;
            } else {
                $groups[$key]['paid_egp'] += $amount;
            }

            $description = $expense->other_details ?: ($expense->notes ?: ($expense->expenseType?->name ?? 'دفعة مسددة'));

            $groups[$key]['payments'][] = [
                'amount' => $amount,
                'currency' => $currency,
                'description' => $description,
                'date' => $expenseDate,
                'reference' => 'سند صرف #'.$expense->id,
                'treasury' => $expense->treasury?->name ?? '—',
            ];
        }

        return $this->finalizeGroupRows(array_values($groups));
    }

    /**
     * Build simplified rows for an admin/employee.
     *
     * @return list<array<string, mixed>>
     */
    private function buildAdminRows(int $adminId, ?string $dateFrom, ?string $dateTo): array
    {
        $groups = [];

        foreach ($this->statementRepository->getAdminScheduledExpenses($adminId) as $scheduledItem) {
            $scheduledDate = $scheduledItem->next_due_date?->format('Y-m-d') ?? '';
            if ($scheduledDate !== '' && ! $this->isDateWithinRange($scheduledDate, $dateFrom, $dateTo)) {
                continue;
            }

            $key = 'scheduled_'.$scheduledItem->id;
            $currency = $scheduledItem->currency ?? 'EGP';
            $amount = (float) $scheduledItem->amount;

            $groups[$key] = $this->initGroupRow(
                $scheduledItem->title,
                'مستحق مجدول',
                $scheduledDate
            );

            if ($currency === 'EUR') {
                $groups[$key]['due_eur'] = $amount;
            } else {
                $groups[$key]['due_egp'] = $amount;
            }
        }

        foreach ($this->statementRepository->getAdminExpenses($adminId) as $expense) {
            $expenseDate = $expense->transaction_date?->format('Y-m-d')
                ?? $expense->created_at?->format('Y-m-d')
                ?? now()->format('Y-m-d');

            if (! $this->isDateWithinRange($expenseDate, $dateFrom, $dateTo)) {
                continue;
            }

            $key = 'general_admin';
            $currency = $expense->currency ?? 'EGP';
            $amount = (float) $expense->amount;

            if (! isset($groups[$key])) {
                $groups[$key] = $this->initGroupRow(
                    'مصروفات ومستحقات الموظف',
                    'رواتب ومكافآت وتوزيعات أرباح',
                    $expenseDate
                );
            }

            if ($currency === 'EUR') {
                $groups[$key]['paid_eur'] += $amount;
            } else {
                $groups[$key]['paid_egp'] += $amount;
            }

            $description = $expense->other_details ?: ($expense->notes ?: ($expense->expenseType?->name ?? 'دفعة مسددة'));

            $groups[$key]['payments'][] = [
                'amount' => $amount,
                'currency' => $currency,
                'description' => $description,
                'date' => $expenseDate,
                'reference' => 'سند صرف #'.$expense->id,
                'treasury' => $expense->treasury?->name ?? '—',
            ];
        }

        return $this->finalizeGroupRows(array_values($groups));
    }

    /**
     * @return array<string, mixed>
     */
    private function initGroupRow(string $title, string $subtitle, string $date): array
    {
        return [
            'contract_id' => null,
            'title' => $title,
            'subtitle' => $subtitle,
            'date' => $date,
            'due_egp' => 0.0,
            'due_eur' => 0.0,
            'supplier_cost_eur' => 0.0,
            'net_profit_eur' => 0.0,
            'is_supplier_settled' => false,
            'paid_egp' => 0.0,
            'paid_eur' => 0.0,
            'payments' => [],
        ];
    }

    /**
     * @param  list<array<string, mixed>>  $rows
     * @return list<array<string, mixed>>
     */
    private function finalizeGroupRows(array $rows): array
    {
        foreach ($rows as $index => $row) {
            usort($rows[$index]['payments'], fn (array $first, array $second): int => strcmp((string) $first['date'], (string) $second['date']));

            $remainingEgp = (float) $row['due_egp'] - (float) $row['paid_egp'];
            $remainingEur = (float) $row['due_eur'] - (float) $row['paid_eur'];

            $rows[$index]['remaining_egp'] = $remainingEgp;
            $rows[$index]['remaining_eur'] = $remainingEur;

            $totalDue = (float) $row['due_egp'] + (float) $row['due_eur'];
            $totalPaid = (float) $row['paid_egp'] + (float) $row['paid_eur'];
            $totalRemaining = $remainingEgp + $remainingEur;

            if ($totalRemaining <= 0.009 && $totalPaid > 0) {
                $rows[$index]['status_key'] = 'paid';
                $rows[$index]['status_label'] = 'خالص';
            } elseif ($totalPaid > 0 && $totalDue > 0) {
                $rows[$index]['status_key'] = 'partial';
                $rows[$index]['status_label'] = 'مسدد جزئياً';
            } else {
                $rows[$index]['status_key'] = 'due';
                $rows[$index]['status_label'] = 'مستحق';
            }
        }

        return $rows;
    }

    private function isDateWithinRange(string $date, ?string $dateFrom, ?string $dateTo): bool
    {
        if ($dateFrom !== null && Carbon::parse($date)->lt(Carbon::parse($dateFrom))) {
            return false;
        }

        if ($dateTo !== null && Carbon::parse($date)->gt(Carbon::parse($dateTo))) {
            return false;
        }

        return true;
    }

    /**
     * @param  list<array<string, mixed>>  $rows
     * @return list<array<string, mixed>>
     */
    private function applyRowFilters(array $rows, string $currencyFilter, string $statusFilter): array
    {
        $filtered = [];

        foreach ($rows as $row) {
            if ($statusFilter !== 'all' && $row['status_key'] !== $statusFilter) {
                continue;
            }

            if ($currencyFilter === 'EUR' && (float) $row['due_eur'] <= 0 && (float) $row['paid_eur'] <= 0) {
                continue;
            }

            if ($currencyFilter === 'EGP' && (float) $row['due_egp'] <= 0 && (float) $row['paid_egp'] <= 0) {
                continue;
            }

            $filtered[] = $row;
        }

        return $filtered;
    }

    /**
     * @param  list<array<string, mixed>>  $rows
     * @return array<string, float>
     */
    private function calculateSummary(array $rows): array
    {
        $dueEgp = 0.0;
        $paidEgp = 0.0;
        $dueEur = 0.0;
        $paidEur = 0.0;
        $supplierCostEur = 0.0;
        $netProfitEur = 0.0;

        foreach ($rows as $row) {
            $dueEgp += (float) $row['due_egp'];
            $paidEgp += (float) $row['paid_egp'];
            $dueEur += (float) $row['due_eur'];
            $paidEur += (float) $row['paid_eur'];
            $supplierCostEur += (float) ($row['supplier_cost_eur'] ?? 0);
            $netProfitEur += (float) ($row['net_profit_eur'] ?? 0);
        }

        return [
            'due_egp' => $dueEgp,
            'paid_egp' => $paidEgp,
            'remaining_egp' => $dueEgp - $paidEgp,
            'due_eur' => $dueEur,
            'paid_eur' => $paidEur,
            'remaining_eur' => $dueEur - $paidEur,
            'supplier_cost_eur' => $supplierCostEur,
            'net_profit_eur' => $netProfitEur,
        ];
    }
}
