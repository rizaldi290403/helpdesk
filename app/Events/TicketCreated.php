<?php

namespace App\Events;

use App\Models\Ticket;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Str;

class TicketCreated implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(public Ticket $ticket)
    {
        $ticket->loadMissing('reporter');
    }

    public function broadcastOn(): array
    {
        return [new PrivateChannel('it-support')];
    }

    public function broadcastAs(): string
    {
        return 'ticket.created';
    }

    public function broadcastWith(): array
    {
        return [
            'id' => $this->ticket->id,
            'ticket_number' => $this->ticket->ticket_number,
            'reporter' => $this->ticket->reporter_name
                ?? $this->ticket->reporter?->name
                ?? 'Pelapor',
            'category' => $this->ticket->category,
            'priority' => $this->ticket->priority,
            'trouble' => Str::limit($this->ticket->trouble, 140),
            'url' => route('tickets.index'),
        ];
    }
}