<?php
namespace App\Services;

use Illuminate\Support\Facades\Http;

class Telegram
{
    public function send(string $text): void
    {
        $token = config('services.telegram.token');
        $chat  = config('services.telegram.chat_id');
        if (! $token || ! $chat) return;

        Http::timeout(10)
            ->post("https://api.telegram.org/bot{$token}/sendMessage", [
                'chat_id' => $chat, 'text' => $text,
            ])->throw();
    }
}