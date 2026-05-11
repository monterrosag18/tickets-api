<?php

namespace App\Services;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

class DiscordAlertService
{
    public function sendExceptionAlert(Request $request, Throwable $exception): void
    {
        $this->send([
            'embeds' => [[
                'title' => 'Error interno en la API',
                'color' => 15158332,
                'fields' => [
                    $this->field('Endpoint', '/'.$request->path(), true),
                    $this->field('Metodo', $request->method(), true),
                    $this->field('IP', (string) $request->ip(), true),
                    $this->field('Fecha', now()->toDateTimeString(), true),
                    $this->field('Mensaje', $exception->getMessage() ?: 'Error sin mensaje.'),
                ],
                'timestamp' => now()->toIso8601String(),
            ]],
        ]);
    }

    public function sendRateLimitAlert(Request $request, array $headers = [], ?int $attempts = null): void
    {
        $this->send([
            'embeds' => [[
                'title' => 'Rate limit excedido',
                'color' => 16753920,
                'fields' => [
                    $this->field('Endpoint', '/'.$request->path(), true),
                    $this->field('IP', (string) $request->ip(), true),
                    $this->field('Timestamp', now()->toDateTimeString(), true),
                    $this->field('Intentos', (string) ($attempts ?? 'limite superado'), true),
                    $this->field('Retry-After', (string) ($headers['Retry-After'] ?? 'N/A'), true),
                ],
                'timestamp' => now()->toIso8601String(),
            ]],
        ]);
    }

    public function sendCriticalAlert(string $title, array $details = []): void
    {
        $fields = collect($details)
            ->map(fn ($value, $key) => $this->field((string) $key, (string) $value, true))
            ->values()
            ->all();

        $this->send([
            'embeds' => [[
                'title' => $title,
                'color' => 10038562,
                'fields' => $fields,
                'timestamp' => now()->toIso8601String(),
            ]],
        ]);
    }

    private function send(array $payload): void
    {
        $webhook = config('services.discord.webhook_url');

        if (! $webhook) {
            return;
        }

        try {
            Http::timeout(5)->post($webhook, $payload);
        } catch (Throwable $exception) {
            Log::warning('No se pudo enviar alerta a Discord.', [
                'message' => $exception->getMessage(),
            ]);
        }
    }

    private function field(string $name, string $value, bool $inline = false): array
    {
        return [
            'name' => $name,
            'value' => mb_substr($value, 0, 1000),
            'inline' => $inline,
        ];
    }
}
