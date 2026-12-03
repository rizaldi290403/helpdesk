<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-2xl font-bold tracking-tight text-slate-800">
                    Dashboard
                </h2>
                <p class="mt-1 text-sm text-slate-500">
                    Selamat datang, {{ auth()->user()->name }}!
                    Berikut ringkasan aktivitas Helpdesk.
                </p>
            </div>

            @if(auth()->user()->role === 'user')
                <a href="{{ route('tickets.create') }}"
                   class="inline-flex items-center justify-center rounded-xl bg-indigo-600 px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700">
                    + Buat Tiket
                </a>
            @endif
        </div>
    </x-slot>

    <div class="space-y-8">
        {{-- MONITORING PERANGKAT AGEN --}}
        @if(in_array(auth()->user()->role, ['admin', 'it', 'supervisor']))
            <section class="space-y-4">
                <div>
                    <h3 class="text-lg font-bold text-slate-800">
                        Monitoring Perangkat Agen
                    </h3>
                    <p class="mt-1 text-sm text-slate-500">
                        Kondisi pemeriksaan perangkat hari ini —
                        {{ now()->translatedFormat('d F Y') }}
                    </p>
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
                    @php
                        $monitorCards = [
                            [
                                'label' => 'Total Agen Aktif',
                                'value' => $monitoring['total_agents'],
                                'icon' => '👥',
                                'color' => 'indigo',
                            ],
                            [
                                'label' => 'Sudah Diperiksa',
                                'value' => $monitoring['checked'],
                                'icon' => '🔍',
                                'color' => 'blue',
                            ],
                            [
                                'label' => 'Kondisi Normal',
                                'value' => $monitoring['ok'],
                                'icon' => '✓',
                                'color' => 'emerald',
                            ],
                            [
                                'label' => 'Bermasalah',
                                'value' => $monitoring['problem'],
                                'icon' => '⚠️',
                                'color' => 'red',
                            ],
                        ];
                    @endphp

                    @foreach($monitorCards as $card)
                        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                            <div class="flex items-center justify-between">
                                <p class="text-sm font-medium text-slate-500">
                                    {{ $card['label'] }}
                                </p>
                                <span class="text-2xl">{{ $card['icon'] }}</span>
                            </div>
                            <p class="mt-4 text-3xl font-bold text-slate-800">
                                {{ $card['value'] }}
                            </p>
                        </div>
                    @endforeach
                </div>

                <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <div class="flex items-center justify-between">
                        <div>
                            <h4 class="font-bold text-slate-800">
                                Progres Pemeriksaan Hari Ini
                            </h4>
                            <p class="mt-1 text-sm text-slate-500">
                                {{ $monitoring['checked'] }} dari
                                {{ $monitoring['total_agents'] }} agen telah diperiksa
                            </p>
                        </div>
                        <span class="text-lg font-bold text-indigo-600">
                            {{ $monitoring['total_agents'] > 0
                                ? round(($monitoring['checked'] / $monitoring['total_agents']) * 100)
                                : 0 }}%
                        </span>
                    </div>

                    <div class="mt-4 h-3 overflow-hidden rounded-full bg-slate-100">
                        <div class="h-full rounded-full bg-indigo-600 transition-all"
                             style="width: {{ $monitoring['total_agents'] > 0
                                ? min(100, ($monitoring['checked'] / $monitoring['total_agents']) * 100)
                                : 0 }}%">
                        </div>
                    </div>

                    <p class="mt-2 text-xs text-slate-500">
                        {{ $monitoring['unchecked'] }} agen belum diperiksa.
                    </p>
                </div>

                {{-- AGEN BERMASALAH --}}
                <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                    <div class="border-b border-slate-100 p-5">
                        <h4 class="font-bold text-slate-800">
                            Agen Membutuhkan Penanganan
                        </h4>
                        <p class="mt-1 text-sm text-slate-500">
                            Daftar agen dengan hasil pemeriksaan bermasalah hari ini.
                        </p>
                    </div>

                    @forelse($problemAgents as $item)
                        <div class="flex flex-col gap-2 border-b border-slate-100 p-5 last:border-0 sm:flex-row sm:items-center sm:justify-between">
                            <div>
                                <p class="font-semibold text-slate-800">
                                    {{ $item->agent?->name ?? '-' }}
                                </p>
                                <p class="mt-1 text-sm text-slate-500">
                                    Extension: {{ $item->agent?->extension ?? '-' }}
                                    · Kubikal: {{ $item->agent?->cubicle ?? '-' }}
                                </p>
                                <p class="mt-2 text-sm text-red-600">
                                    {{ $item->damage_note ?: 'Belum ada catatan kerusakan.' }}
                                </p>
                            </div>

                            <span class="text-xs text-slate-500">
                                Pemeriksa: {{ $item->examiner?->name ?? '-' }}
                            </span>
                        </div>
                    @empty
                        <div class="p-8 text-center">
                            <p class="text-3xl">✅</p>
                            <p class="mt-2 font-semibold text-slate-700">
                                Tidak ada perangkat bermasalah
                            </p>
                            <p class="mt-1 text-sm text-slate-500">
                                Belum ada laporan kerusakan hari ini.
                            </p>
                        </div>
                    @endforelse
                </div>

                <div>
                    <a href="{{ route('daily-checks.index') }}"
                       class="inline-flex items-center rounded-xl bg-indigo-600 px-5 py-3 text-sm font-semibold text-white transition hover:bg-indigo-700">
                        Lihat Rekap Daily Check →
                    </a>
                </div>
            </section>
        @endif

        {{-- STATISTIK USER --}}
        @if(auth()->user()->role === 'user')
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
                @php
                    $cards = [
                        ['label' => 'Total Tiket Saya', 'value' => $stats['total'], 'color' => 'indigo', 'icon' => '📋'],
                        ['label' => 'Menunggu', 'value' => $stats['open'], 'color' => 'amber', 'icon' => '⏳'],
                        ['label' => 'Sedang Diproses', 'value' => $stats['in_progress'], 'color' => 'blue', 'icon' => '⚙️'],
                        ['label' => 'Selesai', 'value' => $stats['resolved'], 'color' => 'emerald', 'icon' => '✓'],
                    ];
                @endphp

                @foreach($cards as $card)
                    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                        <div class="flex items-center justify-between">
                            <p class="text-sm font-medium text-slate-500">{{ $card['label'] }}</p>
                            <span class="text-2xl">{{ $card['icon'] }}</span>
                        </div>
                        <p class="mt-4 text-3xl font-bold text-slate-800">
                            {{ $card['value'] }}
                        </p>
                    </div>
                @endforeach
            </div>
        @endif

        {{-- STATISTIK IT --}}
        @if(auth()->user()->role === 'it')
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
                @php
                    $cards = [
                        ['label' => 'Total Tiket', 'value' => $stats['total'], 'icon' => '📋'],
                        ['label' => 'Tiket Menunggu', 'value' => $stats['open'], 'icon' => '⏳'],
                        ['label' => 'Sedang Diproses', 'value' => $stats['in_progress'], 'icon' => '⚙️'],
                        ['label' => 'Tiket Saya Tangani', 'value' => $stats['my_handled'], 'icon' => '🛠️'],
                    ];
                @endphp

                @foreach($cards as $card)
                    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                        <div class="flex items-center justify-between">
                            <p class="text-sm font-medium text-slate-500">{{ $card['label'] }}</p>
                            <span class="text-2xl">{{ $card['icon'] }}</span>
                        </div>
                        <p class="mt-4 text-3xl font-bold text-slate-800">
                            {{ $card['value'] }}
                        </p>
                    </div>
                @endforeach
            </div>
        @endif

        {{-- STATISTIK ADMIN --}}
        @if(auth()->user()->role === 'admin')
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-3">
                @php
                    $cards = [
                        ['label' => 'Total Seluruh Tiket', 'value' => $stats['total'], 'icon' => '📋'],
                        ['label' => 'Tiket Menunggu', 'value' => $stats['open'], 'icon' => '⏳'],
                        ['label' => 'Sedang Diproses', 'value' => $stats['in_progress'], 'icon' => '⚙️'],
                        ['label' => 'Tiket Selesai', 'value' => $stats['resolved'], 'icon' => '✓'],
                        ['label' => 'Total User', 'value' => $stats['users'], 'icon' => '👥'],
                        ['label' => 'Total Tim IT', 'value' => $stats['it'], 'icon' => '🛠️'],
                    ];
                @endphp

                @foreach($cards as $card)
                    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                        <div class="flex items-center justify-between">
                            <p class="text-sm font-medium text-slate-500">{{ $card['label'] }}</p>
                            <span class="text-2xl">{{ $card['icon'] }}</span>
                        </div>
                        <p class="mt-4 text-3xl font-bold text-slate-800">
                            {{ $card['value'] }}
                        </p>
                    </div>
                @endforeach
            </div>
        @endif

        {{-- TIKET TERBARU --}}
        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="flex flex-col gap-3 border-b border-slate-100 p-5 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h3 class="text-lg font-bold text-slate-800">Tiket Terbaru</h3>
                    <p class="mt-1 text-sm text-slate-500">
                        5 tiket terakhir yang tercatat.
                    </p>
                </div>

                <a href="{{ route('tickets.index') }}"
                   class="text-sm font-semibold text-indigo-600 hover:text-indigo-800">
                    Lihat semua tiket →
                </a>
            </div>

            <div class="divide-y divide-slate-100">
                @forelse($recentTickets as $ticket)
                    <div class="p-5 transition hover:bg-slate-50">
                        <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                            <div class="min-w-0 flex-1">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="font-semibold text-slate-800">
                                        Tiket #{{ $ticket->id }}
                                    </span>

                                    @if($ticket->status === 'open')
                                        <span class="rounded-full bg-amber-100 px-3 py-1 text-xs font-semibold text-amber-700">
                                            Menunggu
                                        </span>
                                    @elseif($ticket->status === 'in_progress')
                                        <span class="rounded-full bg-blue-100 px-3 py-1 text-xs font-semibold text-blue-700">
                                            Diproses
                                        </span>
                                    @else
                                        <span class="rounded-full bg-emerald-100 px-3 py-1 text-xs font-semibold text-emerald-700">
                                            Selesai
                                        </span>
                                    @endif
                                </div>

                                <p class="mt-2 break-words text-sm text-slate-700">
                                    {{ $ticket->trouble }}
                                </p>

                                <div class="mt-3 flex flex-wrap gap-x-4 gap-y-2 text-xs text-slate-500">
                                    <span>📁 {{ $ticket->category }}</span>

                                    <span>
                                        Prioritas:
                                        <strong class="{{ $ticket->priority === 'tinggi' ? 'text-red-600' : ($ticket->priority === 'sedang' ? 'text-amber-600' : 'text-emerald-600') }}">
                                            {{ ucfirst($ticket->priority) }}
                                        </strong>
                                    </span>

                                    @if(auth()->user()->role !== 'user')
                                        <span>Pelapor: {{ $ticket->reporter->name ?? '-' }}</span>
                                    @endif

                                    @if($ticket->handler)
                                        <span>IT: {{ $ticket->handler->name }}</span>
                                    @else
                                        <span>IT: Belum ditangani</span>
                                    @endif
                                </div>
                            </div>

                            <div class="shrink-0 text-xs text-slate-400">
                                {{ $ticket->created_at?->format('d M Y, H:i') }}
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="p-10 text-center">
                        <div class="text-4xl">📭</div>
                        <p class="mt-3 font-semibold text-slate-700">
                            Belum ada tiket
                        </p>
                        <p class="mt-1 text-sm text-slate-500">
                            Tiket yang tercatat akan muncul di sini.
                        </p>
                    </div>
                @endforelse
            </div>
        </section>

    </div>
</x-app-layout>
