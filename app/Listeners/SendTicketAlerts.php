<?php

namespace App\Listeners;

use App\Events\TicketCreated;
use App\Models\User;
use App\Notifications\NewTicketNotification;
use App\Services\Telegram;
use App\Services\Whatsapp;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Notification;

class SendTicketAlerts implements ShouldQueue
{
    public function handle(TicketCreated $event): void
    {
        $ticket = $event->ticket->loadMissing('reporter');
        $its    = User::whereIn('role', ['it', 'admin'])->get();

        Notification::send($its, new NewTicketNotification($ticket));

        $badge = match ($ticket->priority) {
            'tinggi' => '🔴 TINGGI',
            'sedang' => '🟡 Sedang',
            default  => '🟢 Rendah',
        };

        $msg = "🎫 Tiket baru #{$ticket->id} ({$badge})\n"
             . "Kategori: {$ticket->category}\n"
             . "Pelapor: {$ticket->reporter->name}\n"
             . "Kendala: {$ticket->trouble}\n"
             . route('tickets.index');

        try {
            app(Telegram::class)->send($msg);
        } catch (\Throwable $e) {
            report($e);
        }

        try {
            app(Whatsapp::class)->send(
                $its->pluck('phone')->filter()->values()->all(),
                $msg
            );
        } catch (\Throwable $e) {
            report($e);
        }
    }
}