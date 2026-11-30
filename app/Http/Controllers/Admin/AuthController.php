<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Auth\LoginRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function index(): View|RedirectResponse
    {
        if (admin()->check()) {
            return redirect('admin/home');
        }

        return view('Admin.auth.login');
    }

    public function login(LoginRequest $request): JsonResponse
    {
        if (admin()->attempt($request->validated())) {
            $currentAdmin = admin()->user();

            if ($currentAdmin && ! $currentAdmin->is_active) {
                admin()->logout();

                return response()->json([
                    'errors' => ['تم إيقاف هذا الحساب، يرجى التواصل مع الإدارة.'],
                ], 422);
            }

            if ($currentAdmin && ! $currentAdmin->canAccessAdminPanel() && ! $currentAdmin->canAccessAccountingPanel()) {
                admin()->logout();

                return response()->json([
                    'errors' => ['ليس لديك صلاحية الدخول إلى لوحة التحكم أو المنظومة المالية.'],
                ], 422);
            }

            $wantsAccounting = $request->routeIs('accounting.post_login')
                || str_contains($request->header('referer', ''), 'accounting');

            if ($wantsAccounting && $currentAdmin?->canAccessAccountingPanel()) {
                $redirectUrl = route('accounting.dashboard');
            } elseif ($currentAdmin?->canAccessAdminPanel()) {
                $redirectUrl = route('admin.home');
            } else {
                $redirectUrl = route('accounting.dashboard');
            }

            return response()->json([
                'message' => 'تم تسجيل الدخول بنجاح',
                'url' => $redirectUrl,
            ]);
        }

        return response()->json([
            'errors' => ['بيانات الدخول غير صحيحة، يرجى التأكد من البريد وكلمة المرور.'],
        ], 422);
    }

    public function logout(): RedirectResponse
    {
        admin()->logout();
        my_toaster('تم تسجيل الخروج بنجاح', 'warning');

        return redirect('admin/login');
    }
}
