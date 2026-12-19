<?php

declare(strict_types=1);

namespace App\Services\Admin;

use App\Models\Admin;
use App\Repositories\AdminRepository;
use App\Repositories\RoleRepository;
use App\Repositories\ScheduledItemRepository;
use DomainException;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\DataTables;

class AdminService
{
    public function __construct(
        protected AdminRepository $repository,
        protected ScheduledItemRepository $scheduledItemRepository,
        protected RoleRepository $roleRepository
    ) {}

    public function getFormDependencies(): array
    {
        return [
            'roles' => $this->roleRepository->getActiveRoles(),
        ];
    }

    public function getDataTable(): JsonResponse
    {
        $currentAdminId = (int) (admin()->id() ?? 0);
        $query = $this->repository->getDataTableQuery($currentAdminId);

        return DataTables::of($query)
            ->addColumn('salary_formatted', function (Admin $admin): string {
                $salary = (float) ($admin->monthly_salary ?? 0);
                if ($salary <= 0) {
                    return '<span class="text-muted">—</span>';
                }

                $symbol = currencySymbol($admin->salary_currency ?? 'EGP');

                return '<span class="badge badge-light border text-primary font-weight-bold px-2 py-1">'.number_format($salary, 2).' '.$symbol.'</span>';
            })
            ->addColumn('role_badge', function (Admin $admin): string {
                if ($admin->role === null) {
                    return '<span class="badge badge-danger">مدير عام</span>';
                }

                $color = $admin->role->is_super_admin ? 'badge-danger' : 'badge-primary';

                return '<span class="badge '.$color.'">'.e($admin->role->name).'</span>';
            })
            ->addColumn('status_badge', fn (Admin $admin): string => tableStatus((bool) $admin->is_active))
            ->addColumn('action', fn (Admin $admin): string => tableAction($admin->id, true, true))
            ->addColumn('checkbox', fn (Admin $admin): string => tableCheckbox($admin->id))
            ->escapeColumns([])
            ->make(true);
    }

    public function store(array $data): Admin
    {
        return DB::transaction(function () use ($data): Admin {
            $admin = $this->repository->create($data);
            $this->scheduledItemRepository->syncAdminSalarySchedule($admin);

            return $admin;
        });
    }

    public function update(Admin $admin, array $data): bool
    {
        if (empty($data['password'])) {
            unset($data['password']);
        }

        return DB::transaction(function () use ($admin, $data): bool {
            $updated = $this->repository->update($admin, $data);
            $admin->refresh();
            $this->scheduledItemRepository->syncAdminSalarySchedule($admin);

            return $updated;
        });
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function updateProfile(Admin $admin, array $data): bool
    {
        if (empty($data['password'])) {
            unset($data['password']);
        }
        unset($data['confirm_password']);

        return $this->repository->update($admin, $data);
    }

    public function delete(Admin $admin): bool
    {
        if ($admin->id === (int) admin()->id()) {
            throw new DomainException(__('messages.general.cannot_delete_self'));
        }

        return $this->repository->delete($admin);
    }

    public function deleteMultiple(array $ids): int
    {
        $safeIds = array_diff($ids, [(int) admin()->id()]);

        return ! empty($safeIds) ? $this->repository->deleteMultiple($safeIds) : 0;
    }
}
