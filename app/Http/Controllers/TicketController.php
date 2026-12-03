<?php

namespace App\Http\Controllers;

use App\Events\TicketCreated;
use App\Events\TicketUpdated;
use App\Exports\TicketsExport;
use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Maatwebsite\Excel\Facades\Excel;

class TicketController extends Controller
{
    public function index(Request $request)
    {
        $isIt = Gate::allows('it');
        $isAdmin = Gate::allows('admin');

        $isUser = Gate::allows('user');

        $search = trim($request->query('search', ''));
        $status = $request->query('status', '');

        $tickets = Ticket::with(['reporter', 'handler'])
        ->when($isUser, fn ($q) =>
            $q->where('reporter_id', $request->user()->id)
        )
        ->when($search !== '', function ($q) use ($search) {
            $q->where(function ($query) use ($search) {
                $query->where('ticket_number', 'like', "%{$search}%")
                    ->orWhere('reporter_name', 'like', "%{$search}%")
                    ->orWhere('trouble', 'like', "%{$search}%")
                    ->orWhereHas('reporter', function ($reporter) use ($search) {
                        $reporter->where('name', 'like', "%{$search}%");
                    });
            });
        })
        ->when(in_array($status, ['open', 'in_progress', 'resolved'], true), function ($q) use ($status) {
            $q->where('status', $status);
        })
        ->latest()
        ->paginate(20)
        ->withQueryString();

        return view('tickets.index', compact(
            'tickets',
            'isIt',
            'isAdmin',
            'isUser',
            'search',
            'status'
        ));
    }

    // FORM LAPOR IT PUBLIK
    public function publicCreate()
    {
        return view('tickets.public-create');
    }
    
    // SIMPAN LAPORAN TANPA LOGIN
    public function publicStore(Request $request)
    {
        $data = $request->validate([
            'reporter_name' => ['required', 'string', 'min:2', 'max:255'],
            'trouble' => ['required', 'string', 'min:5', 'max:2000'],
        ], [
            'reporter_name.required' => 'Nama wajib diisi.',
            'reporter_name.min' => 'Nama minimal 2 karakter.',
            'trouble.required' => 'Keterangan trouble wajib diisi.',
            'trouble.min' => 'Keterangan minimal 5 karakter.',
        ]);
    
        $ticket = Ticket::create([
            'reporter_id' => null,
            'reporter_name' => $data['reporter_name'],
            'trouble' => $data['trouble'],
            'category' => 'Lainnya',
            'priority' => 'sedang',
            'status' => 'open',
        ]);
    
        // Nomor tiket berdasarkan tanggal dan ID tiket
        $ticketNumber = 'IT-' . now()->format('Ymd') . '-' .
            str_pad($ticket->id, 4, '0', STR_PAD_LEFT);
    
        $ticket->update([
            'ticket_number' => $ticketNumber,
        ]);
    
        // Kirim notifikasi real-time ke panel IT
        TicketCreated::dispatch($ticket->fresh());
    
        return view('tickets.public-success', compact('ticket'));
    }

    public function create()
    {
        abort_unless(Gate::allows('user'), 403);

        return view('tickets.create');
    }

    public function store(Request $request)
    {
        abort_unless(Gate::allows('user'), 403);

        $data = $request->validate([
            'category' => ['required', Rule::in(Ticket::CATEGORIES)],
            'priority' => ['required', Rule::in(Ticket::PRIORITIES)],
            'trouble'  => ['required', 'string', 'min:5', 'max:2000'],
        ]);

        $ticket = Ticket::create([
            'reporter_id' => $request->user()->id,
            'category'    => $data['category'],
            'priority'    => $data['priority'],
            'trouble'     => $data['trouble'],
        ]);

        TicketCreated::dispatch($ticket);

        return redirect()->route('tickets.index')
            ->with('status', 'Laporan terkirim ke tim IT.');
    }

    public function take(Request $request, Ticket $ticket)
    {
        $taken = Ticket::where('id', $ticket->id)
            ->where('status', 'open')
            ->update([
                'status'     => 'in_progress',
                'handled_by' => $request->user()->id,
            ]);

        abort_if($taken === 0, 409, 'Tiket sudah diambil IT lain.');

        TicketUpdated::dispatch($ticket->fresh(), 'taken');

        return back()->with('status', 'Tiket berhasil diambil.');
    }

    public function resolve(Request $request, Ticket $ticket)
    {
        abort_unless(
            $ticket->status === 'in_progress'
            && $ticket->handled_by === $request->user()->id,
            403,
            'Tiket ini bukan tanggung jawab Anda atau sudah selesai.'
        );

        $data = $request->validate([
            'resolution' => ['required', 'string', 'max:2000'],
        ]);

        $ticket->update([
            'status'      => 'resolved',
            'resolution'  => $data['resolution'],
            'resolved_at' => now(),
        ]);

        TicketUpdated::dispatch($ticket->fresh(), 'resolved');

        return back()->with('status', 'Tiket berhasil diselesaikan.');
    }

    public function export(Request $request)
    {
        abort_unless(Gate::allows('admin'), 403);

        $request->validate([
            'from' => ['nullable', 'date'],
            'to'   => ['nullable', 'date', 'after_or_equal:from'],
        ]);

        return Excel::download(
            new TicketsExport(
                $request->input('from'),
                $request->input('to')
            ),
            'laporan-tiket-' . now()->format('Ymd-His') . '.xlsx'
        );
    }
}
