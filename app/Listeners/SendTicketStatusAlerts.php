<?php

namespace App\Listeners;

use App\Events\TicketUpdated;
use App\Notifications\TicketStatusNotification;
use App\Services\Telegram;
use App\Services\Whatsapp;
use Illuminate\Contracts\Queue\ShouldQueue;

class SendTicketStatusAlerts implements ShouldQueue
{
    public function handle(TicketUpdated $event): void
    {
        $ticket   = $event->ticket->loadMissing(['reporter', 'handler']);
        $reporter = $ticket->reporter;
        $msg      = $event->message();

        // Notifikasi tersimpan untuk pelapor (diambil dan selesai)
        $reporter->notify(new TicketStatusNotification($ticket, $msg));

        // WA dan Telegram hanya saat tiket selesai
        if ($event->type !== 'resolved') {
            return;
        }

        try {
            app(Telegram::class)->send("✅ {$msg}\nPelapor: {$reporter->name}");
        } catch (\Throwable $e) {
            report($e);
        }

        try {
            if ($reporter->phone) {
                app(Whatsapp::class)->send([$reporter->phone], "✅ {$msg}");
            }
        } catch (\Throwable $e) {
            report($e);
        }
    }
}