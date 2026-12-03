<?php
namespace App\Services;

use Illuminate\Support\Facades\Http;

class Whatsapp
{
    public function send(array $numbers, string $text): void
    {
        $token = config('services.whatsapp.token');
        $url   = config('services.whatsapp.url');
        if (! $token || ! $url || empty($numbers)) return;

        Http::timeout(15)
            ->withHeaders(['Authorization' => $token])
            ->asForm()
            ->post($url, [
                'target'      => implode(',', $numbers),
                'message'     => $text,
                'countryCode' => '62',
            ])->throw();
    }
}