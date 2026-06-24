<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Illuminate\Validation\ValidationException;
use Illuminate\Auth\AuthenticationException;
use App\Exceptions\PosException;
use Throwable;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->append(\App\Http\Middleware\LocalizationMiddleware::class);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        $exceptions->render(function (Throwable $e, Request $request) {
            if ($request->is('api/*') || $request->expectsJson() || true) {
                $responder = new class {
                    use \App\Traits\ApiResponse;
                };

                if ($e instanceof PosException) {
                    return $responder->errorResponse(
                        $e->getMessage(),
                        $e->getErrorCode(),
                        null,
                        $e->getHttpStatus()
                    );
                }

                if ($e instanceof ValidationException) {
                    return $responder->errorResponse(
                        __('messages.validation_error'),
                        '4220000',
                        $e->errors(),
                        422
                    );
                }

                if ($e instanceof NotFoundHttpException) {
                    return $responder->errorResponse(
                        __('messages.not_found'),
                        '4040000',
                        null,
                        404
                    );
                }

                if ($e instanceof AuthenticationException) {
                    return $responder->errorResponse(
                        __('messages.unauthenticated'),
                        '4010000',
                        null,
                        401
                    );
                }

                return $responder->errorResponse(
                    __('messages.server_error') . ': ' . $e->getMessage(),
                    '5000000',
                    null,
                    500
                );
            }
        });
    })->create();
