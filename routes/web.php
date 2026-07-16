<?php
//web.php
use App\Http\Controllers\Notificacion\NotificacionController;
use App\Http\Controllers\Notificacion\TelegramWebhookController;
use Illuminate\Support\Facades\Route;


Route::get('/', [NotificacionController::class, 'index'])->name('alerta.index');; //Ver la pagina index (No requerido)
Route::post('/enviar-alerta', [NotificacionController::class, 'enviarAlerta'])->name('alerta.enviar'); //btn Enviar alerta (No requerido)
Route::post('/alumnos/{alumno}/marcar', [NotificacionController::class, 'marcar'])->name('alerta.marcar'); //btn entrar/salir (No requerido)
Route::get('/alumnos/{alumno}/qr', [NotificacionController::class, 'generarQr'])->name('alumno.qr'); //Generar el qr (No requerido)


//Ruta para procesar el bot en telegram (Hacer el registro en el bot)//(indispensable)
Route::post('/api/telegram/webhook', [TelegramWebhookController::class, 'handle']);


//Ruta para procesar el qr ({codigo} => id) //(indispensable)
Route::get('/qr/{codigo}', [NotificacionController::class, 'procesarQr'])->name('qr.procesar');
