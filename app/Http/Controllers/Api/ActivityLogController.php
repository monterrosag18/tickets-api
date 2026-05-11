<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Concerns\HandlesApiExceptions;
use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Throwable;

class ActivityLogController extends Controller
{
    use HandlesApiExceptions;

    public function index(Request $request): JsonResponse
    {
        try {
            $logs = ActivityLog::with('user:id,name,email')
                ->latest()
                ->paginate((int) $request->query('per_page', 15));

            return ApiResponse::success($logs, 'Logs consultados correctamente.');
        } catch (Throwable $exception) {
            return $this->handleException($exception, $request, 'No se pudieron consultar los logs.');
        }
    }
}
