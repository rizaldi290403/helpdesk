<?php

namespace App\Notifications;

use App\Models\Ticket;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Str;

class NewTicketNotification extends Notification
{
    public function __construct(public Ticket $ticket)
    {
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'ticket_id' => $this->ticket->id,
            'reporter'  => $this->ticket->reporter->name,
            'trouble'   => Str::limit($this->ticket->trouble, 140),
        ];
    }
}