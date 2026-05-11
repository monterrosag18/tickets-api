<?php

namespace App\Services;

use App\Models\ActivityLog;
use App\Models\Device;
use App\Models\Ticket;

class MetricsService
{
    public function summary(): array
    {
        return [
            'tickets' => [
                'total' => Ticket::count(),
                'open' => Ticket::where('status', 'open')->count(),
                'in_progress' => Ticket::where('status', 'in_progress')->count(),
                'closed' => Ticket::whereIn('status', ['resolved', 'closed'])->count(),
            ],
            'devices' => [
                'total' => Device::count(),
                'available' => Device::where('status', 'available')->count(),
                'assigned' => Device::where('status', 'assigned')->count(),
                'maintenance' => Device::where('status', 'maintenance')->count(),
            ],
            'logs' => [
                'total' => ActivityLog::count(),
                'last_24_hours' => ActivityLog::where('created_at', '>=', now()->subDay())->count(),
            ],
        ];
    }
}
