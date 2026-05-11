<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Concerns\HandlesApiExceptions;
use App\Http\Controllers\Controller;
use App\Services\MetricsService;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Throwable;

class DashboardController extends Controller
{
    use HandlesApiExceptions;

    public function __construct(
        private readonly MetricsService $metricsService
    ) {
    }

    public function metrics(Request $request): JsonResponse
    {
        try {
            return ApiResponse::success($this->metricsService->summary(), 'Metricas consultadas correctamente.');
        } catch (Throwable $exception) {
            return $this->handleException($exception, $request, 'No se pudieron consultar las metricas.');
        }
    }
}
