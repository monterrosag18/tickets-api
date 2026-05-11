<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Concerns\HandlesApiExceptions;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTicketRequest;
use App\Http\Requests\UpdateTicketRequest;
use App\Models\Ticket;
use App\Services\TicketService;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Throwable;

class TicketController extends Controller
{
    use HandlesApiExceptions;

    public function __construct(
        private readonly TicketService $ticketService
    ) {
    }

    public function index(Request $request): JsonResponse
    {
        try {
            $tickets = $this->ticketService->list($request->only(['status', 'priority', 'category', 'per_page']));

            return ApiResponse::success($tickets, 'Tickets consultados correctamente.');
        } catch (Throwable $exception) {
            return $this->handleException($exception, $request, 'No se pudieron consultar los tickets.');
        }
    }

    public function store(StoreTicketRequest $request): JsonResponse
    {
        try {
            $ticket = $this->ticketService->create($request->user(), $request->validated());

            return ApiResponse::success($ticket, 'Ticket creado correctamente.', 201);
        } catch (Throwable $exception) {
            return $this->handleException($exception, $request, 'No se pudo crear el ticket.');
        }
    }

    public function show(Request $request, Ticket $ticket): JsonResponse
    {
        try {
            return ApiResponse::success(
                $ticket->load(['user:id,name,email,department', 'device:id,name,type,asset_tag,status']),
                'Ticket consultado correctamente.'
            );
        } catch (Throwable $exception) {
            return $this->handleException($exception, $request, 'No se pudo consultar el ticket.');
        }
    }

    public function update(UpdateTicketRequest $request, Ticket $ticket): JsonResponse
    {
        try {
            $ticket = $this->ticketService->update($request->user(), $ticket, $request->validated());

            return ApiResponse::success($ticket, 'Ticket actualizado correctamente.');
        } catch (Throwable $exception) {
            return $this->handleException($exception, $request, 'No se pudo actualizar el ticket.');
        }
    }

    public function destroy(Request $request, Ticket $ticket): JsonResponse
    {
        try {
            $this->ticketService->delete($request->user(), $ticket);

            return ApiResponse::success(null, 'Ticket eliminado correctamente.');
        } catch (Throwable $exception) {
            return $this->handleException($exception, $request, 'No se pudo eliminar el ticket.');
        }
    }

    public function history(Request $request, Ticket $ticket): JsonResponse
    {
        try {
            return ApiResponse::success($this->ticketService->history($ticket), 'Historial consultado correctamente.');
        } catch (Throwable $exception) {
            return $this->handleException($exception, $request, 'No se pudo consultar el historial.');
        }
    }
}
