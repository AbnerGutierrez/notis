<?php

namespace App\Http\Controllers\Notificacion;

use App\Exceptions\AlumnoNoEncontradoException;
use App\Http\Controllers\Controller;
use App\Models\Alumno;
use App\Services\QrScanService;
use App\Services\TelegramService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Endroid\QrCode\QrCode;
use Endroid\QrCode\Writer\PngWriter;
use Endroid\QrCode\Builder\Builder;

class NotificacionController extends Controller
{
    //(No indispensable)
    public function index()
    {
        $alumnos = Alumno::orderBy('nombre')->get();
        return view('Notificacion.NotiIndex', compact('alumnos'));
    }
    //(No indispensable)
    public function marcar(Request $request, Alumno $alumno, TelegramService $telegram)
    {
        $request->validate([
            'tipo' => 'required|in:entrando,saliendo',
        ]);

        $alumno->estado = $request->tipo === 'entrando' ? 'dentro' : 'fuera';
        $alumno->save();

        if ($alumno->chat_id_padre) {
            $accion = $request->tipo === 'entrando' ? 'ingresó a' : 'salió de';
            $telegram->enviarMensaje(
                $alumno->chat_id_padre,
                "🔔 Su hijo(a) {$alumno->nombre} {$accion} la institución. Hora: " . now()->format('H:i')
            );
        }

        return back()->with('success', "Se registró el movimiento de {$alumno->nombre}.");
    }
    //(No indispensable)
    public function generarQr(Alumno $alumno)
    {
        $url = route('qr.procesar', $alumno->codigo_qr);
        $builder = new Builder(
            writer: new PngWriter(),
            data: $url,   // <-- antes era $alumno->codigo_qr
            size: 300,
            margin: 10,
        );

        $result = $builder->build();

        return response($result->getString(), 200)
            ->header('Content-Type', 'image/png');
    }


    //Funcion para procesar el qr ({codigo} => id)  //(indispensable)
    public function procesarQr($codigo, QrScanService $qrScanService)
    {
        try {
            $resultado = $qrScanService->procesarEscaneo($codigo);
        } catch (AlumnoNoEncontradoException $e) {
            abort(404, $e->getMessage());
        }

        return view('Notificacion.qr-resultado', [
            'mensaje' => $resultado['mensaje'],
            'alumno'  => $resultado['alumno'],
        ]);
    }
    //(No indispensable)
    public function enviarAlerta(Request $request)
    {
        $token = config('services.telegram.token');
        $chatId = config('services.telegram.chat_id');

        $response = Http::post("https://api.telegram.org/bot{$token}/sendMessage", [
            'chat_id' => $chatId,
            'text' => 'Recibiste una notificación desde el sistema de alertas',
        ]);

        if ($response->failed()) {
            Log::error('Error enviando notificación a Telegram', $response->json());
            return back()->with('error', 'No se pudo enviar la notificación.');
        }

        return back()->with('success', 'Notificación enviada correctamente.');
    }
}
