<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Models\Admin;
use App\Models\ContractTracker;
use App\Models\Expense;
use App\Models\Revenue;
use App\Models\ScheduledItem;
use App\Models\Supplier;
use Illuminate\Database\Eloquent\Collection;

class AccountStatementRepository
{
    public function __construct(
        protected Supplier $supplierModel,
        protected Admin $adminModel,
        protected ContractTracker $contractTrackerModel,
        protected Expense $expenseModel,
        protected Revenue $revenueModel,
        protected ScheduledItem $scheduledItemModel
    ) {}

    /**
     * @return Collection<int, Supplier>
     */
    public function getAllSuppliers(): Collection
    {
        return $this->supplierModel->newQuery()->orderBy('name')->get();
    }

    /**
     * @return Collection<int, Admin>
     */
    public function getAllAdmins(): Collection
    {
        return $this->adminModel->newQuery()->orderBy('name')->get();
    }

    public function findSupplier(int $supplierId): ?Supplier
    {
        return $this->supplierModel->newQuery()->find($supplierId);
    }

    public function findAdmin(int $adminId): ?Admin
    {
        return $this->adminModel->newQuery()->find($adminId);
    }

    /**
     * @return Collection<int, ContractTracker>
     */
    public function getSupplierContracts(int $supplierId): Collection
    {
        return $this->contractTrackerModel->newQuery()
            ->where('supplier_id', $supplierId)
            ->where('supplier_cost_eur', '>', 0)
            ->orderBy('created_at')
            ->get();
    }

    /**
     * @return Collection<int, ContractTracker>
     */
    public function getAllContractsWithPrice(): Collection
    {
        return $this->contractTrackerModel->newQuery()
            ->with('supplier')
            ->where('total_price_eur', '>', 0)
            ->orderBy('created_at')
            ->get();
    }

    /**
     * @return Collection<int, Revenue>
     */
    public function getAllContractRevenues(): Collection
    {
        return $this->revenueModel->newQuery()
            ->with(['treasury', 'contractTracker'])
            ->whereNotNull('contract_tracker_id')
            ->orderBy('transaction_date')
            ->orderBy('id')
            ->get();
    }

    /**
     * @return Collection<int, Expense>
     */
    public function getSupplierExpenses(int $supplierId): Collection
    {
        return $this->expenseModel->newQuery()
            ->with(['expenseType', 'treasury', 'contractTracker'])
            ->where('supplier_id', $supplierId)
            ->orderBy('transaction_date')
            ->orderBy('id')
            ->get();
    }

    /**
     * @return Collection<int, Revenue>
     */
    public function getSupplierRevenues(int $supplierId): Collection
    {
        return $this->revenueModel->newQuery()
            ->with(['treasury', 'contractTracker'])
            ->where('supplier_id', $supplierId)
            ->orderBy('transaction_date')
            ->orderBy('id')
            ->get();
    }

    /**
     * @return Collection<int, ScheduledItem>
     */
    public function getSupplierScheduledExpenses(int $supplierId): Collection
    {
        return $this->scheduledItemModel->newQuery()
            ->with(['expenseType', 'contractTracker'])
            ->where('supplier_id', $supplierId)
            ->where('type', 'expense')
            ->where('is_active', true)
            ->orderBy('next_due_date')
            ->orderBy('id')
            ->get();
    }

    /**
     * @return Collection<int, Expense>
     */
    public function getAdminExpenses(int $adminId): Collection
    {
        return $this->expenseModel->newQuery()
            ->with(['expenseType', 'treasury', 'contractTracker'])
            ->where('admin_id', $adminId)
            ->orderBy('transaction_date')
            ->orderBy('id')
            ->get();
    }

    /**
     * @return Collection<int, ScheduledItem>
     */
    public function getAdminScheduledExpenses(int $adminId): Collection
    {
        return $this->scheduledItemModel->newQuery()
            ->with(['expenseType', 'contractTracker'])
            ->where('admin_id', $adminId)
            ->where('type', 'expense')
            ->where('is_active', true)
            ->orderBy('next_due_date')
            ->orderBy('id')
            ->get();
    }
}
