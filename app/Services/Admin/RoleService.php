<?php

declare(strict_types=1);

namespace App\Services\Admin;

use App\Models\Role;
use App\Repositories\RoleRepository;
use Illuminate\Http\JsonResponse;
use Yajra\DataTables\DataTables;

class RoleService
{
    public function __construct(
        protected RoleRepository $repository
    ) {}

    public function getDataTable(): JsonResponse
    {
        $query = $this->repository->getDataTableQuery();

        return DataTables::of($query)
            ->addColumn('panels_badge', function (Role $role): string {
                if ($role->is_super_admin) {
                    return '<span class="badge badge-danger">مدير عام (كافة الصلاحيات)</span>';
                }

                $badges = [];
                if ($role->can_access_admin) {
                    $badges[] = '<span class="badge badge-primary">لوحة التحكم</span>';
                }
                if ($role->can_access_accounting) {
                    $badges[] = '<span class="badge badge-success">المنظومة المالية</span>';
                }

                return $badges !== [] ? implode(' ', $badges) : '<span class="badge badge-secondary">بدون وصول</span>';
            })
            ->addColumn('permissions_count', function (Role $role): string {
                if ($role->is_super_admin) {
                    return '<span class="text-muted">الكل</span>';
                }

                $count = count($role->permissions ?? []);

                return '<span class="badge badge-info">'.$count.' صلاحية</span>';
            })
            ->addColumn('admins_count_badge', fn (Role $role): string => '<span class="badge badge-dark">'.($role->admins_count ?? 0).'</span>')
            ->addColumn('status_badge', fn (Role $role): string => tableStatus((bool) $role->is_active))
            ->addColumn('action', fn (Role $role): string => tableAction($role->id, true, true))
            ->addColumn('checkbox', fn (Role $role): string => tableCheckbox($role->id))
            ->escapeColumns([])
            ->make(true);
    }

    public function getFormDependencies(?Role $role = null): array
    {
        return [
            'panels' => config('rbac.panels', []),
            'actionLabels' => config('rbac.action_labels', []),
            'selectedPermissions' => old('permissions', $role?->permissions ?? []),
            'isSuperAdmin' => (bool) old('is_super_admin', $role?->is_super_admin ?? false),
            'canAccessAdmin' => (bool) old('can_access_admin', $role?->can_access_admin ?? true),
            'canAccessAccounting' => (bool) old('can_access_accounting', $role?->can_access_accounting ?? false),
            'isActive' => (bool) old('is_active', $role?->is_active ?? true),
        ];
    }

    public function store(array $data): Role
    {
        return $this->repository->create($this->preparePayload($data));
    }

    public function update(Role $role, array $data): bool
    {
        return $this->repository->update($role, $this->preparePayload($data));
    }

    public function delete(Role $role): bool
    {
        return $this->repository->delete($role);
    }

    public function deleteMultiple(array $ids): int
    {
        return $this->repository->deleteMultiple($ids);
    }

    private function preparePayload(array $data): array
    {
        $isSuperAdmin = (bool) ($data['is_super_admin'] ?? false);

        return [
            'name' => $data['name'],
            'is_super_admin' => $isSuperAdmin,
            'can_access_admin' => $isSuperAdmin || (bool) ($data['can_access_admin'] ?? false),
            'can_access_accounting' => $isSuperAdmin || (bool) ($data['can_access_accounting'] ?? false),
            'is_active' => (bool) ($data['is_active'] ?? true),
            'permissions' => $isSuperAdmin ? [] : array_values(array_unique($data['permissions'] ?? [])),
        ];
    }
}
