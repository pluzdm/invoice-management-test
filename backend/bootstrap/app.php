<?php

use App\Exceptions\InvoiceNotEditableException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        //
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api', 'api/*') || $request->expectsJson(),
        );

        $exceptions->render(function (
            InvoiceNotEditableException $exception,
            Request $request,
        ): ?JsonResponse {
            if (! $request->is('api', 'api/*')) {
                return null;
            }

            return response()->json(
                ['message' => $exception->getMessage()],
                Response::HTTP_CONFLICT,
            );
        });

        $exceptions->render(function (
            NotFoundHttpException $exception,
            Request $request,
        ): ?JsonResponse {
            if (! $request->is('api', 'api/*')) {
                return null;
            }

            $message = $exception->getPrevious() instanceof ModelNotFoundException
                ? 'Invoice not found.'
                : 'Route not found.';

            return response()->json(
                ['message' => $message],
                Response::HTTP_NOT_FOUND,
            );
        });
    })->create();
