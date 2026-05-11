<?php

namespace App\Http\Controllers\Concerns;

use App\Services\DiscordAlertService;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;
use Throwable;

trait HandlesApiExceptions
{
    protected function handleException(Throwable $exception, Request $request, string $message = 'No fue posible completar la solicitud.'): JsonResponse
    {
        if ($exception instanceof ValidationException) {
            return ApiResponse::error('Los datos enviados no son validos.', 422, $exception->errors());
        }

        report($exception);

        $status = $exception instanceof HttpExceptionInterface ? $exception->getStatusCode() : 500;

        if ($status >= 500) {
            app(DiscordAlertService::class)->sendExceptionAlert($request, $exception);
        }

        return ApiResponse::error(
            $status >= 500 ? $message : ($exception->getMessage() ?: $message),
            $status
        );
    }
}
