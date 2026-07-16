<?php

namespace App\Http\Controllers\Notificacion;

use App\Http\Controllers\Controller;
use App\Models\Alumno;
use App\Services\TelegramService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class TelegramWebhookController extends Controller
{
    public function handle(Request $request, TelegramService $telegram)
    {
        $update = $request->all();

        // Caso 1: el usuario manda /start
        if (isset($update['message']['text']) && $update['message']['text'] === '/start') {
            $chatId = $update['message']['chat']['id'];
            Log::info('ChatId ==> ' . $chatId);
            $telegram->enviarMensaje(
                $chatId,
                "👋 Hola, para recibir notificaciones sobre el ingreso/salida de tu hijo(a), comparte tu contacto presionando el botón de abajo.",
                $this->tecladoCompartirContacto()
            );
        }

        // Caso 2: el usuario comparte su contacto
        if (isset($update['message']['contact'])) {
            $chatId = $update['message']['chat']['id'];
            $telefonoRaw = $update['message']['contact']['phone_number'];
            $ultimos10 = $this->extraerUltimos10Digitos($telefonoRaw);

            Log::info('Teléfono recibido de Telegram ==> ' . $telefonoRaw . ' | normalizado (10 dígitos) ==> ' . $ultimos10);

            $alumnos = Alumno::whereRaw('RIGHT(telefono_padre, 10) = ?', [$ultimos10])->get();

            Log::info('Alumnos encontrados ==> ' . $alumnos->count());

            if ($alumnos->isNotEmpty()) {
                $alumnos->each(fn($alumno) => $alumno->update(['chat_id_padre' => $chatId]));

                $nombres = $alumnos->pluck('nombre')->implode(', ');
                $mensaje = $alumnos->count() > 1
                    ? "✅ ¡Listo! Quedaste registrado para recibir notificaciones de: {$nombres}."
                    : "✅ ¡Listo! Quedaste registrado para recibir notificaciones de {$nombres}.";

                $telegram->enviarMensaje($chatId, $mensaje);
            } else {
                $telegram->enviarMensaje($chatId, "⚠️ No encontramos tu número registrado en el sistema. Contacta a la institución para verificarlo.");
            }
        }

        return response()->json(['ok' => true]);
    }

    private function tecladoCompartirContacto(): array
    {
        return [
            'keyboard' => [
                [
                    [
                        'text' => '📱 Compartir mi contacto',
                        'request_contact' => true,
                    ],
                ],
            ],
            'resize_keyboard' => true,
            'one_time_keyboard' => true,
        ];
    }

    /**
     * Extrae los últimos 10 dígitos de un teléfono, sin importar
     * si trae "+", código de país (52) o el "1" extra de móviles MX.
     */
    private function extraerUltimos10Digitos(string $telefono): string
    {
        $soloNumeros = preg_replace('/[^0-9]/', '', $telefono);
        return substr($soloNumeros, -10);
    }
}
