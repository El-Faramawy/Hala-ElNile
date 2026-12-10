<?php

declare(strict_types=1);

namespace App\Services\Accounting;

use App\Repositories\AccountStatementRepository;
use Carbon\Carbon;

class AccountStatementService
{
    public function __construct(protected AccountStatementRepository $statementRepository) {}

    /**
     * Build full account statement data, running balances, and summary totals.
     *
     * @param  array<string, mixed>  $filters
     * @return array<string, mixed>
     */
    public function getStatementData(array $filters): array
    {
        $partyType = (string) ($filters['party_type'] ?? 'supplier');
        $supplierId = ! empty($filters['supplier_id']) ? (int) $filters['supplier_id'] : null;
        $adminId = ! empty($filters['admin_id']) ? (int) $filters['admin_id'] : null;
        $currencyFilter = (string) ($filters['currency'] ?? 'both');
        $statusFilter = (string) ($filters['status'] ?? 'all');
        $dateFrom = ! empty($filters['date_from']) ? (string) $filters['date_from'] : null;
        $dateTo = ! empty($filters['date_to']) ? (string) $filters['date_to'] : null;

        $suppliers = $this->statementRepository->getAllSuppliers();
        $admins = $this->statementRepository->getAllAdmins();

        $selectedParty = null;
        $rawEntries = [];

        if ($partyType === 'supplier' && $supplierId !== null) {
            $selectedParty = $this->statementRepository->findSupplier($supplierId);
            if ($selectedParty !== null) {
                $rawEntries = $this->collectSupplierEntries($supplierId);
            }
        } elseif ($partyType === 'admin' && $adminId !== null) {
            $selectedParty = $this->statementRepository->findAdmin($adminId);
            if ($selectedParty !== null) {
                $rawEntries = $this->collectAdminEntries($adminId);
            }
        }

        $filteredEntries = $this->applyFilters($rawEntries, $currencyFilter, $statusFilter, $dateFrom, $dateTo);
        $statementRows = $this->calculateRunningBalances($filteredEntries);
        $summary = $this->calculateSummary($statementRows);

        return [
            'suppliers' => $suppliers,
            'admins' => $admins,
            'partyType' => $partyType,
            'supplierId' => $supplierId,
            'adminId' => $adminId,
            'selectedParty' => $selectedParty,
            'currencyFilter' => $currencyFilter,
            'statusFilter' => $statusFilter,
            'dateFrom' => $dateFrom,
            'dateTo' => $dateTo,
            'statementRows' => $statementRows,
            'summary' => $summary,
        ];
    }

    /**
     * @return list<array<string, mixed>>
     */
    private function collectSupplierEntries(int $supplierId): array
    {
        $entries = [];

        foreach ($this->statementRepository->getSupplierContracts($supplierId) as $contract) {
            $entryDate = $contract->issue_date?->format('Y-m-d')
                ?? $contract->created_at?->format('Y-m-d')
                ?? now()->format('Y-m-d');

            $entries[] = [
                'date' => $entryDate,
                'sort_order' => 1,
                'category' => 'مستحق عقد',
                'status_key' => 'due',
                'status_label' => 'مستحق',
                'description' => 'تكلفة مورد للعقد #'.$contract->contract_code.' — '.$contract->applicant_name,
                'reference' => 'عقد '.$contract->contract_code,
                'currency' => 'EUR',
                'amount' => (float) $contract->supplier_cost_eur,
                'debit' => 0.0,
                'credit' => (float) $contract->supplier_cost_eur,
                'treasury' => '—',
                'notes' => $contract->notes ?? '',
            ];
        }

        foreach ($this->statementRepository->getSupplierScheduledExpenses($supplierId) as $scheduledItem) {
            $entryDate = $scheduledItem->next_due_date?->format('Y-m-d')
                ?? $scheduledItem->created_at?->format('Y-m-d')
                ?? now()->format('Y-m-d');

            $description = $scheduledItem->title;
            if ($scheduledItem->contractTracker) {
                $description .= ' (عقد: '.$scheduledItem->contractTracker->contract_code.')';
            }

            $entries[] = [
                'date' => $entryDate,
                'sort_order' => 2,
                'category' => 'بند مجدول مستحق',
                'status_key' => 'due',
                'status_label' => 'مستحق',
                'description' => $description,
                'reference' => 'مجدول #'.$scheduledItem->id,
                'currency' => $scheduledItem->currency ?? 'EGP',
                'amount' => (float) $scheduledItem->amount,
                'debit' => 0.0,
                'credit' => (float) $scheduledItem->amount,
                'treasury' => '—',
                'notes' => $scheduledItem->notes ?? '',
            ];
        }

        foreach ($this->statementRepository->getSupplierExpenses($supplierId) as $expense) {
            $entryDate = $expense->transaction_date?->format('Y-m-d')
                ?? $expense->created_at?->format('Y-m-d')
                ?? now()->format('Y-m-d');

            $description = $expense->expenseType?->name ?? 'سند صرف';
            if ($expense->contractTracker) {
                $description .= ' — عقد '.$expense->contractTracker->contract_code.' ('.$expense->contractTracker->applicant_name.')';
            } elseif (! empty($expense->other_details)) {
                $description .= ' — '.$expense->other_details;
            }

            $entries[] = [
                'date' => $entryDate,
                'sort_order' => 3,
                'category' => 'سند صرف (مصروف)',
                'status_key' => 'paid',
                'status_label' => 'مسدد',
                'description' => $description,
                'reference' => 'سند صرف #'.$expense->id,
                'currency' => $expense->currency ?? 'EGP',
                'amount' => (float) $expense->amount,
                'debit' => (float) $expense->amount,
                'credit' => 0.0,
                'treasury' => $expense->treasury?->name ?? '—',
                'notes' => $expense->notes ?? '',
            ];
        }

        foreach ($this->statementRepository->getSupplierRevenues($supplierId) as $revenue) {
            $entryDate = $revenue->transaction_date?->format('Y-m-d')
                ?? $revenue->created_at?->format('Y-m-d')
                ?? now()->format('Y-m-d');

            $description = 'سند قبض (إيراد)';
            if ($revenue->contractTracker) {
                $description .= ' — عقد '.$revenue->contractTracker->contract_code.' ('.$revenue->contractTracker->applicant_name.')';
            }

            $entries[] = [
                'date' => $entryDate,
                'sort_order' => 4,
                'category' => 'سند قبض (إيراد)',
                'status_key' => 'revenue',
                'status_label' => 'محصّل',
                'description' => $description,
                'reference' => 'سند قبض #'.$revenue->id,
                'currency' => $revenue->received_currency ?? 'EGP',
                'amount' => (float) $revenue->amount,
                'debit' => 0.0,
                'credit' => (float) $revenue->amount,
                'treasury' => $revenue->treasury?->name ?? '—',
                'notes' => $revenue->notes ?? '',
            ];
        }

        return $this->sortEntriesChronologically($entries);
    }

    /**
     * @return list<array<string, mixed>>
     */
    private function collectAdminEntries(int $adminId): array
    {
        $entries = [];

        foreach ($this->statementRepository->getAdminScheduledExpenses($adminId) as $scheduledItem) {
            $entryDate = $scheduledItem->next_due_date?->format('Y-m-d')
                ?? $scheduledItem->created_at?->format('Y-m-d')
                ?? now()->format('Y-m-d');

            $entries[] = [
                'date' => $entryDate,
                'sort_order' => 1,
                'category' => 'مستحق مجدول',
                'status_key' => 'due',
                'status_label' => 'مستحق',
                'description' => $scheduledItem->title,
                'reference' => 'مجدول #'.$scheduledItem->id,
                'currency' => $scheduledItem->currency ?? 'EGP',
                'amount' => (float) $scheduledItem->amount,
                'debit' => 0.0,
                'credit' => (float) $scheduledItem->amount,
                'treasury' => '—',
                'notes' => $scheduledItem->notes ?? '',
            ];
        }

        foreach ($this->statementRepository->getAdminExpenses($adminId) as $expense) {
            $entryDate = $expense->transaction_date?->format('Y-m-d')
                ?? $expense->created_at?->format('Y-m-d')
                ?? now()->format('Y-m-d');

            $description = $expense->expenseType?->name ?? 'سند صرف موظف';
            if (! empty($expense->other_details)) {
                $description .= ' — '.$expense->other_details;
            }

            $entries[] = [
                'date' => $entryDate,
                'sort_order' => 2,
                'category' => 'سند صرف (مصروف)',
                'status_key' => 'paid',
                'status_label' => 'مسدد',
                'description' => $description,
                'reference' => 'سند صرف #'.$expense->id,
                'currency' => $expense->currency ?? 'EGP',
                'amount' => (float) $expense->amount,
                'debit' => (float) $expense->amount,
                'credit' => 0.0,
                'treasury' => $expense->treasury?->name ?? '—',
                'notes' => $expense->notes ?? '',
            ];
        }

        return $this->sortEntriesChronologically($entries);
    }

    /**
     * @param  list<array<string, mixed>>  $entries
     * @return list<array<string, mixed>>
     */
    private function sortEntriesChronologically(array $entries): array
    {
        usort($entries, function (array $firstEntry, array $secondEntry): int {
            $dateComparison = strcmp((string) $firstEntry['date'], (string) $secondEntry['date']);

            if ($dateComparison !== 0) {
                return $dateComparison;
            }

            return $firstEntry['sort_order'] <=> $secondEntry['sort_order'];
        });

        return $entries;
    }

    /**
     * @param  list<array<string, mixed>>  $entries
     * @return list<array<string, mixed>>
     */
    private function applyFilters(
        array $entries,
        string $currencyFilter,
        string $statusFilter,
        ?string $dateFrom,
        ?string $dateTo
    ): array {
        $filtered = [];

        foreach ($entries as $entry) {
            if ($currencyFilter !== 'both' && $entry['currency'] !== $currencyFilter) {
                continue;
            }

            if ($statusFilter !== 'all' && $entry['status_key'] !== $statusFilter) {
                continue;
            }

            if ($dateFrom !== null && Carbon::parse($entry['date'])->lt(Carbon::parse($dateFrom))) {
                continue;
            }

            if ($dateTo !== null && Carbon::parse($entry['date'])->gt(Carbon::parse($dateTo))) {
                continue;
            }

            $filtered[] = $entry;
        }

        return $filtered;
    }

    /**
     * @param  list<array<string, mixed>>  $entries
     * @return list<array<string, mixed>>
     */
    private function calculateRunningBalances(array $entries): array
    {
        $runningEgp = 0.0;
        $runningEur = 0.0;

        foreach ($entries as $index => $entry) {
            $netChange = (float) $entry['debit'] - (float) $entry['credit'];

            if ($entry['currency'] === 'EUR') {
                $runningEur += $netChange;
            } else {
                $runningEgp += $netChange;
            }

            $entries[$index]['running_egp'] = $runningEgp;
            $entries[$index]['running_eur'] = $runningEur;
        }

        return $entries;
    }

    /**
     * @param  list<array<string, mixed>>  $rows
     * @return array<string, float>
     */
    private function calculateSummary(array $rows): array
    {
        $debitEgp = 0.0;
        $creditEgp = 0.0;
        $debitEur = 0.0;
        $creditEur = 0.0;

        foreach ($rows as $row) {
            if ($row['currency'] === 'EUR') {
                $debitEur += (float) $row['debit'];
                $creditEur += (float) $row['credit'];
            } else {
                $debitEgp += (float) $row['debit'];
                $creditEgp += (float) $row['credit'];
            }
        }

        return [
            'debit_egp' => $debitEgp,
            'credit_egp' => $creditEgp,
            'net_egp' => $debitEgp - $creditEgp,
            'debit_eur' => $debitEur,
            'credit_eur' => $creditEur,
            'net_eur' => $debitEur - $creditEur,
        ];
    }
}
