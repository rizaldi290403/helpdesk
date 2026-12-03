<?php

namespace App\Exports;

use App\Models\Ticket;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class TicketsExport implements FromQuery, WithHeadings, WithMapping, ShouldAutoSize
{
    public function __construct(
        private ?string $from = null,
        private ?string $to = null,
    ) {
    }

    public function query()
    {
        return Ticket::query()
            ->with(['reporter', 'handler'])
            ->when($this->from, fn ($q) => $q->whereDate('created_at', '>=', $this->from))
            ->when($this->to, fn ($q) => $q->whereDate('created_at', '<=', $this->to))
            ->orderBy('created_at');
    }

    public function headings(): array
    {
        return [
            'Tanggal-Jam',
            'Pelapor',
            'Kategori',
            'Prioritas',
            'Trouble',
            'Status',
            'Penyelesaian',
            'Waktu Selesai',
            'IT',
        ];
    }

    public function map($ticket): array
    {
        return [
            $ticket->created_at?->format('d/m/Y H:i'),
            $ticket->reporter?->name ?? '',
            $ticket->category,
            ucfirst($ticket->priority),
            $ticket->trouble,
            ucfirst(str_replace('_', ' ', $ticket->status)),
            $ticket->resolution ?? '',
            $ticket->resolved_at?->format('d/m/Y H:i') ?? '',
            $ticket->handler?->name ?? '',
        ];
    }
}
