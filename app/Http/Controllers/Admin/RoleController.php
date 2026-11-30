<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Common\MultiDeleteRequest;
use App\Http\Requests\Admin\Role\StoreRoleRequest;
use App\Http\Requests\Admin\Role\UpdateRoleRequest;
use App\Models\Role;
use App\Services\Admin\RoleService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RoleController extends Controller
{
    public function __construct(
        protected RoleService $roleService
    ) {}

    public function index(Request $request): View|JsonResponse
    {
        if ($request->ajax()) {
            return $this->roleService->getDataTable();
        }

        return view('Admin.Role.index');
    }

    public function create(): View
    {
        return view('Admin.Role.parts.create', $this->roleService->getFormDependencies());
    }

    public function store(StoreRoleRequest $request): JsonResponse
    {
        $this->roleService->store($request->validated());

        return response()->json([
            'status' => 200,
            'message' => __('messages.general.created_success'),
        ]);
    }

    public function edit(Role $role): View
    {
        return view('Admin.Role.parts.edit', array_merge(
            ['role' => $role],
            $this->roleService->getFormDependencies($role)
        ));
    }

    public function update(UpdateRoleRequest $request, Role $role): JsonResponse
    {
        $this->roleService->update($role, $request->validated());

        return response()->json([
            'status' => 200,
            'message' => __('messages.general.updated_success'),
        ]);
    }

    public function destroy(Role $role): JsonResponse
    {
        $this->roleService->delete($role);

        return response()->json([
            'status' => 200,
            'message' => __('messages.general.deleted_success'),
        ]);
    }

    public function multiDelete(MultiDeleteRequest $request): JsonResponse
    {
        $this->roleService->deleteMultiple($request->validated('ids'));

        return response()->json([
            'status' => 200,
            'message' => __('messages.general.deleted_multiple_success'),
        ]);
    }
}
