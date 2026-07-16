<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class TelegramService
{
    protected string $token;

    public function __construct()
    {
        $this->token = config('services.telegram.token');
    }

    public function enviarMensaje(string $chatId, string $texto, ?array $replyMarkup = null): bool
    {
        $payload = [
            'chat_id' => $chatId,
            'text' => $texto,
        ];

        if ($replyMarkup) {
            $payload['reply_markup'] = json_encode($replyMarkup);
        }

        $response = Http::post("https://api.telegram.org/bot{$this->token}/sendMessage", $payload);

        if ($response->failed()) {
            Log::error('Error enviando mensaje Telegram', $response->json() ?? []);
            return false;
        }

        return true;
    }
}
