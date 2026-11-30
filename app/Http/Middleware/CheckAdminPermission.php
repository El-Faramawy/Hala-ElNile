<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use App\Models\Admin;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckAdminPermission
{
    public function handle(Request $request, Closure $next): Response
    {
        $currentAdmin = admin()->user();

        if (! $currentAdmin instanceof Admin) {
            return $this->denyAccess($request, 'غير مصرح لك بالوصول');
        }

        if ($currentAdmin->isSuperAdmin()) {
            return $next($request);
        }

        if ($this->isAccountingRequest($request) && ! $currentAdmin->canAccessAccountingPanel()) {
            return $this->denyAccess($request, 'ليس لديك صلاحية الوصول إلى المنظومة المالية');
        }

        if (! $this->isAccountingRequest($request) && ! $currentAdmin->canAccessAdminPanel()) {
            return $this->denyAccess($request, 'ليس لديك صلاحية الوصول إلى لوحة التحكم');
        }

        $requiredPermission = $this->resolvePermission($request);

        if ($requiredPermission !== null && ! $currentAdmin->hasPermission($requiredPermission)) {
            return $this->denyAccess($request, 'ليس لديك صلاحية تنفيذ هذا الإجراء');
        }

        return $next($request);
    }

    private function isAccountingRequest(Request $request): bool
    {
        return $request->is('accounting') || $request->is('accounting/*');
    }

    private function resolvePermission(Request $request): ?string
    {
        $routeName = $request->route()?->getName();

        if (! is_string($routeName) || $routeName === '') {
            return null;
        }

        $routeMap = config('rbac.route_map', []);

        foreach ($routeMap as $routePrefix => $moduleKey) {
            if ($routeName === $routePrefix) {
                return str_contains($moduleKey, '.') ? $moduleKey : "{$moduleKey}.view";
            }

            $prefixWithDot = "{$routePrefix}.";

            if (str_starts_with($routeName, $prefixWithDot)) {
                if (str_contains($moduleKey, '.')) {
                    return $moduleKey;
                }

                $routeAction = substr($routeName, strlen($prefixWithDot));
                $action = config("rbac.action_map.{$routeAction}", 'view');

                return "{$moduleKey}.{$action}";
            }
        }

        return null;
    }

    private function denyAccess(Request $request, string $message): Response
    {
        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'message' => $message,
                'errors' => [$message],
            ], 403);
        }

        abort(403, $message);
    }
}
