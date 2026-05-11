<?php

namespace Database\Seeders;

use App\Models\Device;
use App\Models\Ticket;
use App\Models\TicketHistory;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::firstOrCreate(
            ['email' => 'admin@empresa.com'],
            [
                'name' => 'Administrador TI',
                'password' => Hash::make('Password123!'),
                'role' => 'admin',
                'department' => 'Tecnologia',
                'phone' => '3000000000',
            ]
        );

        $employee = User::firstOrCreate(
            ['email' => 'usuario@empresa.com'],
            [
                'name' => 'Usuario Demo',
                'password' => Hash::make('Password123!'),
                'role' => 'employee',
                'department' => 'Operaciones',
                'phone' => '3111111111',
            ]
        );

        $devices = [
            [
                'name' => 'Laptop Dell Latitude 5420',
                'type' => 'laptop',
                'brand' => 'Dell',
                'model' => 'Latitude 5420',
                'serial_number' => 'DL-5420-0001',
                'asset_tag' => 'ACT-LAP-001',
                'status' => 'available',
                'notes' => 'Equipo listo para asignacion.',
            ],
            [
                'name' => 'PC Lenovo ThinkCentre',
                'type' => 'pc',
                'brand' => 'Lenovo',
                'model' => 'ThinkCentre M720',
                'serial_number' => 'LN-M720-0002',
                'asset_tag' => 'ACT-PC-002',
                'status' => 'available',
                'notes' => 'Equipo de escritorio.',
            ],
            [
                'name' => 'Tablet Samsung Tab A',
                'type' => 'tablet',
                'brand' => 'Samsung',
                'model' => 'Galaxy Tab A',
                'serial_number' => 'SM-TAB-0003',
                'asset_tag' => 'ACT-TAB-003',
                'status' => 'maintenance',
                'notes' => 'En revision preventiva.',
            ],
        ];

        foreach ($devices as $device) {
            Device::firstOrCreate(
                ['serial_number' => $device['serial_number']],
                $device
            );
        }

        $ticket = Ticket::firstOrCreate(
            ['title' => 'Laptop no enciende'],
            [
                'user_id' => $employee->id,
                'device_id' => Device::where('asset_tag', 'ACT-LAP-001')->value('id'),
                'description' => 'El equipo no responde al boton de encendido.',
                'category' => 'incident',
                'priority' => 'high',
                'status' => 'open',
            ]
        );

        TicketHistory::firstOrCreate(
            [
                'ticket_id' => $ticket->id,
                'new_status' => 'open',
            ],
            [
                'user_id' => $admin->id,
                'old_status' => null,
                'comment' => 'Ticket creado desde datos iniciales.',
            ]
        );
    }
}
