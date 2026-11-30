<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Models\Role;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;

class RoleRepository
{
    public function getDataTableQuery(): Builder
    {
        return Role::query()->withCount('admins')->latest('id');
    }

    public function getActiveRoles(): Collection
    {
        return Role::query()
            ->where('is_active', true)
            ->orderBy('name')
            ->get(['id', 'name', 'is_super_admin']);
    }

    public function create(array $data): Role
    {
        return Role::create($data);
    }

    public function update(Role $role, array $data): bool
    {
        return $role->update($data);
    }

    public function delete(Role $role): bool
    {
        return (bool) $role->delete();
    }

    public function deleteMultiple(array $ids): int
    {
        return Role::whereIn('id', $ids)->delete();
    }
}
