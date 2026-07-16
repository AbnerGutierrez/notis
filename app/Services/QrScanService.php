<?php
// app/Services/QrScanService.php

namespace App\Services;

use App\Exceptions\AlumnoNoEncontradoException;
use App\Models\Alumno;

class QrScanService
{
    public function __construct(
        protected TelegramService $telegram
    ) {}

    /**
     * Procesa el escaneo de un código QR: busca al alumno,
     * cambia su estado (toggle entrada/salida - 0/1) y notifica por Telegram.
     *
     * @throws AlumnoNoEncontradoException
     */
    public function procesarEscaneo(string $codigo): array
    {
        $alumno = Alumno::where('codigo_qr', $codigo)->first();

        if (!$alumno) {
            throw new AlumnoNoEncontradoException($codigo);
        }

        $estadoActual = $alumno->estado;
        $nuevoEstado = !$estadoActual;

        $alumno->estado = $nuevoEstado;
        $alumno->save();

        if ($alumno->chat_id_padre) {
            $accion = $nuevoEstado === true ? 'ingresó a' : 'salió de';
            $this->telegram->enviarMensaje(
                $alumno->chat_id_padre,
                "🔔 Su hijo(a) {$alumno->nombre} {$accion} la institución. Hora: " . now()->format('H:i')
            );
        }

        $mensaje = $nuevoEstado === true
            ? "✅ Se registró la entrada de {$alumno->nombre}."
            : "✅ Se registró la salida de {$alumno->nombre}.";

        return [
            'alumno' => $alumno,
            'nuevo_estado' => $nuevoEstado,
            'mensaje' => $mensaje,
        ];
    }
}
