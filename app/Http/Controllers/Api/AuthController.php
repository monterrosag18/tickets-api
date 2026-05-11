<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Concerns\HandlesApiExceptions;
use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Services\AuthService;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Throwable;

class AuthController extends Controller
{
    use HandlesApiExceptions;

    public function __construct(
        private readonly AuthService $authService
    ) {
    }

    public function register(RegisterRequest $request): JsonResponse
    {
        try {
            $data = $this->authService->register($request->validated());

            return ApiResponse::success($data, 'Usuario registrado correctamente.', 201);
        } catch (Throwable $exception) {
            return $this->handleException($exception, $request, 'No se pudo registrar el usuario.');
        }
    }

    public function login(LoginRequest $request): JsonResponse
    {
        try {
            $data = $this->authService->login($request->validated());

            return ApiResponse::success($data, 'Login correcto.');
        } catch (Throwable $exception) {
            return $this->handleException($exception, $request, 'No se pudo iniciar sesion.');
        }
    }

    public function me(Request $request): JsonResponse
    {
        return ApiResponse::success($request->user(), 'Usuario autenticado.');
    }

    public function logout(Request $request): JsonResponse
    {
        try {
            $request->user()->currentAccessToken()?->delete();

            return ApiResponse::success(null, 'Sesion cerrada correctamente.');
        } catch (Throwable $exception) {
            return $this->handleException($exception, $request, 'No se pudo cerrar sesion.');
        }
    }
}
