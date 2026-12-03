<?php

namespace App\Events;

use App\Models\Ticket;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Str;

class TicketUpdated implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    // $type: 'taken' (diambil IT) atau 'resolved' (selesai)
    public function __construct(public Ticket $ticket, public string $type)
    {
        $ticket->loadMissing(['reporter', 'handler']);
    }

    public function message(): string
    {
        $name = $this->ticket->handler?->name ?? 'tim IT';

        if ($this->type === 'taken') {
            return "Tiket #{$this->ticket->id} sedang ditangani oleh {$name}.";
        }

        return "Tiket #{$this->ticket->id} sudah selesai ditangani oleh {$name}. "
             . 'Penyelesaian: ' . Str::limit((string) $this->ticket->resolution, 200);
    }

    public function broadcastOn(): array
    {
        return [new PrivateChannel('user.' . $this->ticket->reporter_id)];
    }

    public function broadcastAs(): string
    {
        return 'ticket.updated';
    }

    public function broadcastWith(): array
    {
        return [
            'id'      => $this->ticket->id,
            'type'    => $this->type,
            'message' => $this->message(),
            'url'     => route('tickets.index'),
        ];
    }
}