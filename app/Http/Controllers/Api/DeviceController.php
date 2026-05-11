<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Concerns\HandlesApiExceptions;
use App\Http\Controllers\Controller;
use App\Http\Requests\AssignDeviceRequest;
use App\Http\Requests\StoreDeviceRequest;
use App\Services\DeviceService;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Throwable;

class DeviceController extends Controller
{
    use HandlesApiExceptions;

    public function __construct(
        private readonly DeviceService $deviceService
    ) {
    }

    public function index(Request $request): JsonResponse
    {
        try {
            return ApiResponse::success($this->deviceService->list(), 'Dispositivos consultados correctamente.');
        } catch (Throwable $exception) {
            return $this->handleException($exception, $request, 'No se pudieron consultar los dispositivos.');
        }
    }

    public function store(StoreDeviceRequest $request): JsonResponse
    {
        try {
            $device = $this->deviceService->create($request->user(), $request->validated());

            return ApiResponse::success($device, 'Dispositivo registrado correctamente.', 201);
        } catch (Throwable $exception) {
            return $this->handleException($exception, $request, 'No se pudo registrar el dispositivo.');
        }
    }

    public function assign(AssignDeviceRequest $request): JsonResponse
    {
        try {
            $assignment = $this->deviceService->assign($request->user(), $request->validated());

            return ApiResponse::success($assignment, 'Dispositivo asignado correctamente.', 201);
        } catch (Throwable $exception) {
            return $this->handleException($exception, $request, 'No se pudo asignar el dispositivo.');
        }
    }
}
