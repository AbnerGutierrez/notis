<?php
//api.php

use App\Http\Controllers\Notificacion\TelegramWebhookController;
use Illuminate\Support\Facades\Route;

Route::post('/telegram/webhook', [TelegramWebhookController::class, 'handle']);
