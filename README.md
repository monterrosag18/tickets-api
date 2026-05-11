# Tickets API Laravel + SQL Server

API REST para administrar tickets tecnicos, dispositivos, asignaciones, logs, alertas por Discord y monitoreo con Sentry.

## Tecnologias

- PHP 8.3
- Laravel 11
- SQL Server 2022
- Docker Compose
- Laravel Sanctum
- Discord Webhooks
- Sentry

## Requisitos

Antes de iniciar, tener instalado:

- Docker Desktop
- Git
- Postman, opcional para probar la coleccion

No es obligatorio instalar PHP o Composer en la maquina, porque la aplicacion corre dentro del contenedor `app`.

## Levantar el proyecto

```bash
cd tickets-api-laravel
copy .env.example .env
docker compose up -d --build
```

Cuando los contenedores esten arriba, ejecutar:

```bash
docker compose exec app php artisan migrate --seed
docker compose exec app php artisan route:list
```

En Linux o Mac, copiar el entorno con:

```bash
cp .env.example .env
```

La API queda disponible en:

```txt
http://localhost:8000/api
```

## Variables importantes

```env
DB_CONNECTION=sqlsrv
DB_HOST=sqlserver
DB_PORT=1433
DB_DATABASE=ticket_api
DB_USERNAME=sa
DB_PASSWORD=YourStrong!Passw0rd

DISCORD_WEBHOOK_URL=
SENTRY_LARAVEL_DSN=
API_RATE_LIMIT_PER_MINUTE=10
```

`DB_HOST=sqlserver` funciona porque Laravel y SQL Server viven dentro de la misma red de Docker Compose.

Las variables de Discord y Sentry quedan vacias para configurarlas con datos reales del proyecto:

```env
DISCORD_WEBHOOK_URL=
SENTRY_LARAVEL_DSN=
```

Sin esos valores la API funciona normal, pero no envia alertas externas.

## Usuario inicial

El seeder crea este usuario:

```txt
email: admin@empresa.com
password: Password123!
```

Tambien crea un usuario demo:

```txt
email: usuario@empresa.com
password: Password123!
```

## Autenticacion

Primero se hace login:

```http
POST /api/login
```

Body:

```json
{
  "email": "admin@empresa.com",
  "password": "Password123!"
}
```

La respuesta devuelve un token. En los endpoints protegidos se envia:

```http
Authorization: Bearer TOKEN_AQUI
```

## Verificacion rapida

Probar que la API responde:

```bash
curl http://localhost:8000/
```

Probar login:

```bash
curl -X POST http://localhost:8000/api/login ^
  -H "Content-Type: application/json" ^
  -H "Accept: application/json" ^
  -d "{\"email\":\"admin@empresa.com\",\"password\":\"Password123!\"}"
```

Luego copiar el token y usarlo en endpoints protegidos:

```bash
curl http://localhost:8000/api/devices ^
  -H "Accept: application/json" ^
  -H "Authorization: Bearer TOKEN_AQUI"
```

## Endpoints principales

| Metodo | Endpoint | Descripcion |
| --- | --- | --- |
| POST | `/api/register` | Registrar usuario |
| POST | `/api/login` | Login |
| GET | `/api/tickets` | Obtener tickets |
| GET | `/api/tickets/{id}` | Obtener ticket |
| POST | `/api/tickets` | Crear ticket |
| PUT | `/api/tickets/{id}` | Actualizar ticket |
| DELETE | `/api/tickets/{id}` | Eliminar ticket |
| POST | `/api/devices/assign` | Asignar dispositivo |
| GET | `/api/devices` | Consultar dispositivos |
| GET | `/api/tickets/{id}/history` | Historial de incidentes |
| GET | `/api/activity-logs` | Logs de actividad |
| GET | `/api/dashboard/metrics` | Dashboard basico |
| POST | `/api/debug/error` | Generar error 500 de prueba local |

## Respuesta JSON

Todas las respuestas usan una estructura similar:

```json
{
  "success": true,
  "message": "Operacion exitosa.",
  "data": {},
  "timestamp": "2026-05-11T10:00:00-05:00"
}
```

En errores:

```json
{
  "success": false,
  "message": "Los datos enviados no son validos.",
  "errors": {},
  "timestamp": "2026-05-11T10:00:00-05:00"
}
```

## Discord Webhook

Poner el webhook real en `.env`:

```env
DISCORD_WEBHOOK_URL=https://discord.com/api/webhooks/...
```

Se envia alerta cuando:

- ocurre un error interno 500;
- se supera el rate limit;
- se registra un fallo critico desde el servicio de alertas.

Para verificar el envio de errores, configurar primero `DISCORD_WEBHOOK_URL` y ejecutar:

```bash
docker compose exec app php artisan config:clear
```

## Sentry

Poner el DSN real en `.env`:

```env
SENTRY_LARAVEL_DSN=https://...
```

Laravel captura excepciones inesperadas y tambien se llama a Sentry en errores 500 dentro del manejador global.

Para probar Discord y Sentry en local:

```http
POST /api/debug/error
Authorization: Bearer TOKEN_AQUI
```

Ese endpoint solo funciona en ambiente `local`.

Despues de configurar `SENTRY_LARAVEL_DSN`, limpiar configuracion:

```bash
docker compose exec app php artisan config:clear
```

## Rate limit

El limite queda configurado en:

```env
API_RATE_LIMIT_PER_MINUTE=10
```

Para probarlo, repetir mas de 10 veces el mismo endpoint en menos de un minuto. La API responde `429` y envia alerta a Discord si el webhook esta configurado.

Ejemplo rapido:

```bash
for /L %i in (1,1,12) do curl -X POST http://localhost:8000/api/login -H "Content-Type: application/json" -d "{\"email\":\"admin@empresa.com\",\"password\":\"Password123!\"}"
```

## Coleccion Postman

La coleccion esta en:

```txt
docs/postman_collection.json
```

Importarla en Postman y configurar:

```txt
base_url = http://localhost:8000
token = token generado en login
```

## Comandos utiles

```bash
docker compose ps
docker compose logs -f app
docker compose logs -f sqlserver
docker compose exec app php artisan migrate:fresh --seed
docker compose exec app php artisan config:clear
docker compose exec app php artisan route:list
```

Para detener el ambiente:

```bash
docker compose down
```

## Estructura

- `app/Http/Controllers/Api`: recibe solicitudes y devuelve respuestas.
- `app/Services`: contiene la logica del negocio.
- `app/Http/Requests`: valida datos de entrada.
- `app/Models`: define entidades y relaciones.
- `database/migrations`: crea tablas.
- `database/seeders`: carga datos iniciales.
- `app/Support/ApiResponse.php`: estandariza respuestas JSON.
- `app/Services/DiscordAlertService.php`: envia alertas a Discord.
