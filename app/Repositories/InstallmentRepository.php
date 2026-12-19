<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Models\Installment;
use App\Models\ScheduledItem;
use Illuminate\Database\Eloquent\Builder;

class InstallmentRepository
{
    public function __construct(
        protected Installment $model,
        protected ScheduledItem $scheduledItemModel
    ) {}

    public function getDataTableQuery(?int $contractTrackerId = null): Builder
    {
        $query = $this->model->newQuery()->with('contractTracker')->latest('due_date');

        if ($contractTrackerId !== null) {
            $query->where('contract_tracker_id', $contractTrackerId);
        }

        return $query;
    }

    public function getOverdueQuery(): Builder
    {
        return $this->model->newQuery()
            ->with('contractTracker.jobApplication')
            ->where('status', '!=', 'paid')
            ->whereDate('due_date', '<', now()->toDateString())
            ->orderBy('due_date', 'asc');
    }

    /**
     * @return array{count: int, sum_eur: float}
     */
    public function getOverdueStats(): array
    {
        $baseQuery = $this->model->newQuery()
            ->where('status', '!=', 'paid')
            ->whereDate('due_date', '<', now()->toDateString());

        return [
            'count' => (clone $baseQuery)->count(),
            'sum_eur' => (float) (clone $baseQuery)->sum('amount_eur'),
        ];
    }

    public function findById(int $id): ?Installment
    {
        return $this->model->find($id);
    }

    public function create(array $data): Installment
    {
        return $this->model->create($data);
    }

    public function update(Installment $installment, array $data): bool
    {
        return $installment->update($data);
    }

    public function delete(Installment $installment): bool
    {
        return (bool) $installment->delete();
    }

    public function deleteMultiple(array $ids): int
    {
        return $this->model->whereIn('id', $ids)->delete();
    }

    public function markAsPaid(Installment $installment): bool
    {
        $today = now()->toDateString();
        $updated = $installment->update([
            'status' => 'paid',
            'paid_at' => $today,
        ]);

        if ($updated) {
            $this->scheduledItemModel->newQuery()
                ->where('installment_id', $installment->id)
                ->update([
                    'is_active' => false,
                    'last_paid_at' => $today,
                ]);
        }

        return $updated;
    }
}
