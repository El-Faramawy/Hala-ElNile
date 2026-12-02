<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use App\Http\Middleware\Admin;
use App\Http\Middleware\CheckAdminPermission;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use App\Exceptions\BusinessException;
use Illuminate\Auth\AuthenticationException;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'admin' => Admin::class,
            'admin.permission' => CheckAdminPermission::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {

        // Handle all BusinessException subclasses with a consistent API format
        $exceptions->render(function (BusinessException $e, Request $request): JsonResponse {
            Log::error($e->getErrorKey(), [
                'exception' => $e,
                'url' => $request->fullUrl(),
            ]);

            return new JsonResponse(
                [
                    'code' => $e->getStatusCode(),
                    'errors' => [__($e->getErrorKey())],
                    'data' => null,
                    'messages' => [],
                ],
                $e->getStatusCode()
            );
        });

        // Handle AuthenticationException with standard 401 format
        $exceptions->render(function (AuthenticationException $e, Request $request): JsonResponse {
            return new JsonResponse(
                [
                    'code' => 401,
                    'errors' => [__('messages.auth.unauthenticated')],
                    'data' => null,
                    'messages' => [],
                ],
                401
            );
        });

        // Handle ValidationException with standard 422 format
        $exceptions->render(function (ValidationException $e, Request $request): JsonResponse {
            $formattedErrors = [];
            foreach ($e->errors() as $fieldErrors) {
                foreach ($fieldErrors as $msg) {
                    $formattedErrors[] = $msg;
                }
            }

            return new JsonResponse(
                [
                    'code' => 422,
                    'errors' => $formattedErrors,
                    'data' => null,
                    'messages' => [],
                ],
                422
            );
        });

        // Handle HTTP exceptions (e.g. 403 Forbidden, 404 Not Found) properly
        $exceptions->render(function (HttpExceptionInterface $e, Request $request): ?JsonResponse {
            if ($request->expectsJson() || $request->ajax()) {
                $message = $e->getMessage() ?: ($e->getStatusCode() === 403 ? 'ليس لديك صلاحيات للقيام بهذا الإجراء' : __('messages.general.server_error'));

                return new JsonResponse(
                    [
                        'code' => $e->getStatusCode(),
                        'message' => $message,
                        'errors' => [$message],
                        'data' => null,
                        'messages' => [],
                    ],
                    $e->getStatusCode()
                );
            }

            return null;
        });

        // Catch-all for unhandled exceptions — return JSON only for API/AJAX requests
        $exceptions->render(function (Throwable $e, Request $request): ?JsonResponse {
            if ($request->expectsJson() || $request->ajax() || $request->is('api/*')) {
                Log::error('Unhandled exception', [
                    'exception' => $e,
                    'url' => $request->fullUrl(),
                ]);

                $isTestMode = in_array(config('app.env'), ['test', 'local', 'testing'], true) || (bool) config('app.debug');
                $errorMessage = $isTestMode ? $e->getMessage() : __('messages.general.server_error');

                return new JsonResponse(
                    [
                        'code' => 500,
                        'errors' => [$errorMessage],
                        'data' => null,
                        'messages' => [],
                    ],
                    500
                );
            }

            return null;
        });

    })->create();
