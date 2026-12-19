<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Models\Expense;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;

class ExpenseRepository
{
    public function __construct(protected Expense $model) {}

    public function getDataTableQuery(array $filters = []): Builder
    {
        $query = $this->model->newQuery()
            ->with(['expenseType.expenseCategory', 'treasury', 'contractTracker', 'supplier', 'admin', 'conversion'])
            ->latest('id');

        if (! empty($filters['expense_category_id'])) {
            $categoryId = (int) $filters['expense_category_id'];
            $query->whereHas('expenseType', function (Builder $typeBuilder) use ($categoryId): void {
                $typeBuilder->where('expense_category_id', $categoryId);
            });
        }

        if (! empty($filters['expense_type_id'])) {
            $query->where('expense_type_id', (int) $filters['expense_type_id']);
        }

        if (! empty($filters['treasury_id'])) {
            $query->where('treasury_id', (int) $filters['treasury_id']);
        }

        if (! empty($filters['supplier_id'])) {
            $query->where('supplier_id', (int) $filters['supplier_id']);
        }

        if (! empty($filters['admin_id'])) {
            $query->where('admin_id', (int) $filters['admin_id']);
        }

        if (! empty($filters['currency'])) {
            $query->where('currency', $filters['currency']);
        }

        if (! empty($filters['date_from'])) {
            $query->whereDate('transaction_date', '>=', $filters['date_from']);
        }

        if (! empty($filters['date_to'])) {
            $query->whereDate('transaction_date', '<=', $filters['date_to']);
        }

        if (! empty($filters['search_text'])) {
            $searchText = trim((string) $filters['search_text']);
            $query->where(function (Builder $builder) use ($searchText): void {
                $builder->where('id', $searchText)
                    ->orWhere('other_details', 'like', "%{$searchText}%")
                    ->orWhere('notes', 'like', "%{$searchText}%")
                    ->orWhereHas('contractTracker', function (Builder $contractBuilder) use ($searchText): void {
                        $contractBuilder->where('applicant_name', 'like', "%{$searchText}%")
                            ->orWhere('contract_code', 'like', "%{$searchText}%");
                    })
                    ->orWhereHas('admin', function (Builder $adminBuilder) use ($searchText): void {
                        $adminBuilder->where('name', 'like', "%{$searchText}%");
                    });
            });
        }

        return $query;
    }

    /**
     * @param  array<string, mixed>  $filters
     * @return array{total_egp: float, total_eur: float}
     */
    public function calculateFilteredTotals(array $filters = []): array
    {
        $totalsByCurrency = $this->getDataTableQuery($filters)
            ->setEagerLoads([])
            ->reorder()
            ->selectRaw('currency, COALESCE(SUM(amount), 0) as total_amount')
            ->groupBy('currency')
            ->pluck('total_amount', 'currency');

        return [
            'total_egp' => (float) ($totalsByCurrency['EGP'] ?? 0),
            'total_eur' => (float) ($totalsByCurrency['EUR'] ?? 0),
        ];
    }

    /**
     * @return array{expenses_egp: float, expenses_eur: float}
     */
    public function getSummaryByDateRange(?string $startDate = null, ?string $endDate = null): array
    {
        $baseQuery = $this->model->newQuery();
        if ($startDate !== null) {
            $baseQuery->whereDate('transaction_date', '>=', $startDate);
        }
        if ($endDate !== null) {
            $baseQuery->whereDate('transaction_date', '<=', $endDate);
        }

        return [
            'expenses_egp' => (float) (clone $baseQuery)->where('currency', 'EGP')->sum('amount'),
            'expenses_eur' => (float) (clone $baseQuery)->where('currency', 'EUR')->sum('amount'),
        ];
    }

    public function findById(int $id): ?Expense
    {
        return $this->model->with(['expenseType', 'treasury', 'contractTracker', 'supplier', 'admin', 'conversion'])->find($id);
    }

    public function sumSupplierPaidEur(int $contractTrackerId, int $supplierId, ?int $excludeExpenseId = null): float
    {
        $query = $this->model->newQuery()
            ->where('contract_tracker_id', $contractTrackerId)
            ->where('supplier_id', $supplierId)
            ->where('currency', 'EUR');

        if ($excludeExpenseId !== null) {
            $query->where('id', '!=', $excludeExpenseId);
        }

        return (float) $query->sum('amount');
    }

    /**
     * @param  list<int>  $ids
     * @return Collection<int, Expense>
     */
    public function findManyByIds(array $ids): Collection
    {
        return $this->model->newQuery()->whereIn('id', $ids)->get();
    }

    public function loadWithType(Expense $expense): Expense
    {
        return $expense->loadMissing('expenseType');
    }

    public function create(array $data): Expense
    {
        return $this->model->create($data);
    }

    public function update(Expense $expense, array $data): bool
    {
        return $expense->update($data);
    }

    public function delete(Expense $expense): bool
    {
        return (bool) $expense->delete();
    }

    public function deleteMultiple(array $ids): int
    {
        return $this->model->whereIn('id', $ids)->delete();
    }
}
