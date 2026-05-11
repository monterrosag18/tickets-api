<?php

namespace App\Services;

use App\Models\Ticket;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class TicketService
{
    public function __construct(
        private readonly ActivityLogService $activityLogService
    ) {
    }

    public function list(array $filters = []): LengthAwarePaginator
    {
        return Ticket::query()
            ->with(['user:id,name,email,department', 'device:id,name,type,asset_tag,status'])
            ->when($filters['status'] ?? null, fn ($query, $status) => $query->where('status', $status))
            ->when($filters['priority'] ?? null, fn ($query, $priority) => $query->where('priority', $priority))
            ->when($filters['category'] ?? null, fn ($query, $category) => $query->where('category', $category))
            ->latest()
            ->paginate((int) ($filters['per_page'] ?? 10));
    }

    public function create(User $user, array $data): Ticket
    {
        return DB::transaction(function () use ($user, $data) {
            $ticket = Ticket::create([
                'user_id' => $user->id,
                'device_id' => $data['device_id'] ?? null,
                'title' => $data['title'],
                'description' => $data['description'],
                'category' => $data['category'],
                'priority' => $data['priority'] ?? 'medium',
                'status' => 'open',
            ]);

            $ticket->histories()->create([
                'user_id' => $user->id,
                'old_status' => null,
                'new_status' => 'open',
                'comment' => 'Ticket creado.',
            ]);

            $this->activityLogService->register($user, 'ticket.created', $ticket);

            return $ticket->load(['user:id,name,email', 'device:id,name,type,asset_tag']);
        });
    }

    public function update(User $user, Ticket $ticket, array $data): Ticket
    {
        return DB::transaction(function () use ($user, $ticket, $data) {
            $oldStatus = $ticket->status;
            $newStatus = $data['status'] ?? $oldStatus;

            $payload = collect($data)
                ->except('comment')
                ->toArray();

            if (in_array($newStatus, ['resolved', 'closed', 'cancelled'], true)) {
                $payload['closed_at'] = $ticket->closed_at ?? now();
            }

            if (in_array($newStatus, ['open', 'in_progress'], true)) {
                $payload['closed_at'] = null;
            }

            $ticket->update($payload);

            if ($oldStatus !== $newStatus) {
                $ticket->histories()->create([
                    'user_id' => $user->id,
                    'old_status' => $oldStatus,
                    'new_status' => $newStatus,
                    'comment' => $data['comment'] ?? 'Estado actualizado.',
                ]);
            }

            $this->activityLogService->register($user, 'ticket.updated', $ticket, [
                'old_status' => $oldStatus,
                'new_status' => $newStatus,
            ]);

            return $ticket->refresh()->load(['user:id,name,email', 'device:id,name,type,asset_tag']);
        });
    }

    public function delete(User $user, Ticket $ticket): void
    {
        DB::transaction(function () use ($user, $ticket) {
            $ticket->delete();

            $this->activityLogService->register($user, 'ticket.deleted', Ticket::class, [
                'ticket_id' => $ticket->id,
            ]);
        });
    }

    public function history(Ticket $ticket): Collection
    {
        return $ticket->histories()
            ->with('user:id,name,email')
            ->latest()
            ->get();
    }
}
