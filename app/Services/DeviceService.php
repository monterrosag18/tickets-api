<?php

namespace App\Services;

use App\Models\Device;
use App\Models\DeviceAssignment;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class DeviceService
{
    public function __construct(
        private readonly ActivityLogService $activityLogService
    ) {
    }

    public function list(): Collection
    {
        return Device::with([
            'currentAssignment.user:id,name,email,department',
            'currentAssignment.assignedBy:id,name,email',
        ])
            ->orderBy('name')
            ->get();
    }

    public function create(User $user, array $data): Device
    {
        $device = Device::create($data);

        $this->activityLogService->register($user, 'device.created', $device);

        return $device;
    }

    public function assign(User $actor, array $data): DeviceAssignment
    {
        return DB::transaction(function () use ($actor, $data) {
            $device = Device::lockForUpdate()->findOrFail($data['device_id']);

            if (in_array($device->status, ['maintenance', 'retired'], true)) {
                throw ValidationException::withMessages([
                    'device_id' => ['El dispositivo no esta disponible para asignacion.'],
                ]);
            }

            DeviceAssignment::where('device_id', $device->id)
                ->whereNull('returned_at')
                ->update(['returned_at' => now()]);

            $assignment = DeviceAssignment::create([
                'device_id' => $device->id,
                'user_id' => $data['user_id'],
                'assigned_by' => $actor->id,
                'assigned_at' => now(),
                'notes' => $data['notes'] ?? null,
            ]);

            $device->update(['status' => 'assigned']);

            $this->activityLogService->register($actor, 'device.assigned', $assignment, [
                'device_id' => $device->id,
                'user_id' => $data['user_id'],
            ]);

            return $assignment->load([
                'device:id,name,type,asset_tag,status',
                'user:id,name,email,department',
                'assignedBy:id,name,email',
            ]);
        });
    }
}
