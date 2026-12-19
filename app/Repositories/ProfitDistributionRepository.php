<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Models\Expense;
use App\Models\ExpenseCategory;
use App\Models\ExpenseType;
use App\Models\ProfitDistribution;
use App\Models\ProfitDistributionItem;
use App\Models\Revenue;
use Illuminate\Database\Eloquent\Collection;

class ProfitDistributionRepository
{
    public function __construct(
        protected ProfitDistribution $distributionModel,
        protected ProfitDistributionItem $itemModel,
        protected ExpenseCategory $expenseCategoryModel,
        protected ExpenseType $expenseTypeModel,
        protected Revenue $revenueModel,
        protected Expense $expenseModel
    ) {}

    /**
     * @return Collection<int, ProfitDistribution>
     */
    public function getDistributions(?int $year = null): Collection
    {
        $query = $this->distributionModel->newQuery()
            ->with(['treasury', 'creator', 'items.admin', 'items.expense'])
            ->orderByDesc('year')
            ->orderByDesc('distribution_date')
            ->orderByDesc('id');

        if ($year !== null) {
            $query->where('year', $year);
        }

        return $query->get();
    }

    /**
     * @return list<int>
     */
    public function getAvailableYears(): array
    {
        $distributionYears = $this->distributionModel->newQuery()
            ->select('year')
            ->distinct()
            ->pluck('year')
            ->map(fn (mixed $yearValue): int => (int) $yearValue)
            ->all();

        $currentYear = (int) now()->format('Y');
        $years = array_unique(array_merge([$currentYear, $currentYear - 1], $distributionYears));
        rsort($years);

        return array_values($years);
    }

    /**
     * @return array<string, float>
     */
    public function getAnnualFinancialSummary(int $year): array
    {
        $startDate = "{$year}-01-01";
        $endDate = "{$year}-12-31";

        $revenuesEgp = (float) $this->revenueModel->newQuery()
            ->whereDate('transaction_date', '>=', $startDate)
            ->whereDate('transaction_date', '<=', $endDate)
            ->where('received_currency', 'EGP')
            ->whereNull('conversion_id')
            ->sum('amount');

        $directEurRevenues = (float) $this->revenueModel->newQuery()
            ->whereDate('transaction_date', '>=', $startDate)
            ->whereDate('transaction_date', '<=', $endDate)
            ->where('received_currency', 'EUR')
            ->sum('amount');

        $convertedEurFromEgp = (float) $this->revenueModel->newQuery()
            ->whereDate('transaction_date', '>=', $startDate)
            ->whereDate('transaction_date', '<=', $endDate)
            ->where('received_currency', 'EGP')
            ->whereNotNull('conversion_id')
            ->sum('eur_equivalent');

        $revenuesEur = $directEurRevenues + $convertedEurFromEgp;

        $expensesEgp = (float) $this->expenseModel->newQuery()
            ->whereDate('transaction_date', '>=', $startDate)
            ->whereDate('transaction_date', '<=', $endDate)
            ->where('currency', 'EGP')
            ->sum('amount');

        $expensesEur = (float) $this->expenseModel->newQuery()
            ->whereDate('transaction_date', '>=', $startDate)
            ->whereDate('transaction_date', '<=', $endDate)
            ->where('currency', 'EUR')
            ->sum('amount');

        $distributedEgp = (float) $this->distributionModel->newQuery()
            ->where('year', $year)
            ->where('currency', 'EGP')
            ->sum('total_amount');

        $distributedEur = (float) $this->distributionModel->newQuery()
            ->where('year', $year)
            ->where('currency', 'EUR')
            ->sum('total_amount');

        return [
            'revenues_egp' => $revenuesEgp,
            'revenues_eur' => $revenuesEur,
            'expenses_egp' => $expensesEgp,
            'expenses_eur' => $expensesEur,
            'net_profit_egp' => $revenuesEgp - $expensesEgp,
            'net_profit_eur' => $revenuesEur - $expensesEur,
            'distributed_egp' => $distributedEgp,
            'distributed_eur' => $distributedEur,
        ];
    }

    public function getOrCreateProfitExpenseTypeId(): int
    {
        $existingType = $this->expenseTypeModel->newQuery()
            ->where('name', 'توزيع أرباح سنوية')
            ->first();

        if ($existingType instanceof ExpenseType) {
            return (int) $existingType->id;
        }

        $category = $this->expenseCategoryModel->newQuery()
            ->where('name', 'توزيع الأرباح')
            ->first();

        if (! $category instanceof ExpenseCategory) {
            $category = $this->expenseCategoryModel->create([
                'name' => 'توزيع الأرباح',
                'is_active' => true,
            ]);
        }

        $createdType = $this->expenseTypeModel->create([
            'expense_category_id' => $category->id,
            'name' => 'توزيع أرباح سنوية',
            'is_active' => true,
        ]);

        return (int) $createdType->id;
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function createDistribution(array $data): ProfitDistribution
    {
        return $this->distributionModel->create($data);
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function createItem(array $data): ProfitDistributionItem
    {
        return $this->itemModel->create($data);
    }

    public function loadDeletionRelations(ProfitDistribution $distribution): ProfitDistribution
    {
        return $distribution->loadMissing(['items.expense', 'treasury']);
    }

    public function deleteDistribution(ProfitDistribution $distribution): bool
    {
        return (bool) $distribution->delete();
    }
}
