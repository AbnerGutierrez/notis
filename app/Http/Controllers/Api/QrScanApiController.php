<?php
// app/Http/Controllers/Api/QrScanApiController.php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Exceptions\AlumnoNoEncontradoException;
use App\Services\QrScanService;
use Illuminate\Http\Request;

class QrScanApiController extends Controller
{
    public function scan(Request $request, QrScanService $qrScanService)
    {
        $request->validate([
            'codigo' => 'required|string',
        ]);

        try {
            $resultado = $qrScanService->procesarEscaneo($request->input('codigo'));
        } catch (AlumnoNoEncontradoException $e) {
            return response()->json([
                'success' => false,
                'error'   => 'alumno_no_encontrado',
                'message' => $e->getMessage(),
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => [
                'alumno'  => $resultado['alumno']->nombre,
                'estado'  => $resultado['nuevo_estado'] ? 'dentro' : 'fuera',
                'mensaje' => $resultado['mensaje'],
                'hora'    => now()->toDateTimeString(),
            ],
        ]);
    }
}
