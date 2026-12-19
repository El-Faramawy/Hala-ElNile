<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Profile\UpdateProfileRequest;
use App\Services\Admin\AdminService;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function __construct(protected AdminService $adminService) {}

    public function index(): View
    {
        return view('Admin.Profile.index');
    }

    public function update(UpdateProfileRequest $request): JsonResponse
    {
        $currentAdmin = admin()->user();
        $this->adminService->updateProfile($currentAdmin, $request->validated());

        return response()->json(['message' => 'تم تحديث الملف الشخصي بنجاح']);
    }
}
