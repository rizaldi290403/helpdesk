<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h2 class="font-semibold text-xl text-gray-800">
                    Daily Check IT
                </h2>
                <p class="text-sm text-gray-500">
                    Rekap pemeriksaan kondisi agen harian
                </p>
            </div>

            @can('daily-check-manage')
                <a href="{{ route('daily-checks.create') }}"
                   class="px-4 py-2 bg-indigo-600 text-white rounded-lg text-center hover:bg-indigo-700">
                    + Input Pemeriksaan
                </a>
            @endcan
        </div>
    </x-slot>

    <div class="py-8 max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

        @if (session('status'))
            <div class="p-4 bg-green-50 text-green-700 rounded-lg">
                {{ session('status') }}
            </div>
        @endif

        {{-- RINGKASAN --}}
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="bg-white p-5 rounded-xl shadow-sm">
                <p class="text-sm text-gray-500">Target Pemeriksaan</p>
                <p class="text-3xl font-bold text-indigo-600">5 Agen</p>
            </div>

            <div class="bg-white p-5 rounded-xl shadow-sm">
                <p class="text-sm text-gray-500">Sudah Diperiksa</p>
                <p class="text-3xl font-bold text-gray-800">{{ $summary['total'] - $summary['unchecked'] }}</p>
            </div>

            <div class="bg-white p-5 rounded-xl shadow-sm">
                <p class="text-sm text-gray-500">Kondisi Normal</p>
                <p class="text-3xl font-bold text-green-600">{{ $summary['ok'] }}</p>
            </div>

            <div class="bg-white p-5 rounded-xl shadow-sm">
                <p class="text-sm text-gray-500">Bermasalah</p>
                <p class="text-3xl font-bold text-red-600">{{ $summary['problem'] }}</p>
            </div>
        </div>

        {{-- KALENDER MONITORING --}}
        <div class="bg-white rounded-xl shadow-sm p-5">

            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-5">
                <div>
                    <h3 class="font-semibold text-gray-800">
                        Kalender Daily Check
                    </h3>
                    <p class="text-sm text-gray-500">
                        Monitoring pemeriksaan harian seluruh agen
                    </p>
                </div>

                <div class="flex items-center justify-between sm:justify-end gap-3">
                    <a href="{{ route('daily-checks.index', [
                        'month' => $previousMonth,
                        'date' => $previousMonth . '-01',
                        'cubicle' => $cubicle,
                    ]) }}"
                       class="p-2 border rounded-lg hover:bg-gray-50"
                       title="Bulan sebelumnya">
                        &larr;
                    </a>

                    <span class="font-semibold text-gray-800 min-w-32 text-center">
                        {{ $monthLabel }}
                    </span>

                    <a href="{{ route('daily-checks.index', [
                        'month' => $nextMonth,
                        'date' => $nextMonth . '-01',
                        'cubicle' => $cubicle,
                    ]) }}"
                       class="p-2 border rounded-lg hover:bg-gray-50"
                       title="Bulan berikutnya">
                        &rarr;
                    </a>
                </div>
            </div>

            <div class="grid grid-cols-7 gap-2 mb-2">
                @foreach (['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'] as $dayName)
                    <div class="text-center text-xs font-semibold text-gray-500 py-2">
                        {{ $dayName }}
                    </div>
                @endforeach
            </div>

            <div class="grid grid-cols-7 gap-2">
                @foreach ($calendarDays as $calendarDay)

                    @if (!$calendarDay)
                        <div class="min-h-12 sm:min-h-16"></div>
                    @else
                        @php
                            $colorClass = match ($calendarDay['status']) {
                                'complete' => 'bg-green-100 border-green-300 text-green-800 hover:bg-green-200',
                                'partial' => 'bg-amber-100 border-amber-300 text-amber-800 hover:bg-amber-200',
                                default => 'bg-gray-50 border-gray-200 text-gray-500 hover:bg-gray-100',
                            };
                        
                            $isSelected = $date === $calendarDay['date'];
                        @endphp
                        
                        <a href="{{ route('daily-checks.index', [
                            'date' => $calendarDay['date'],
                            'month' => $month,
                            'cubicle' => $cubicle,
                        ]) }}"
                           class="min-h-12 sm:min-h-16 border rounded-lg p-1 sm:p-2 flex flex-col items-center justify-center transition {{ $colorClass }} {{ $isSelected ? 'ring-2 ring-indigo-500 ring-offset-1' : '' }}">
                        
                            <span class="text-sm font-semibold">
                                {{ $calendarDay['day'] }}
                            </span>
                        
                            @if ($calendarDay['checked'] > 0)
                                <span class="text-[9px] sm:text-xs mt-1">
                                    {{ $calendarDay['checked'] }}/5
                                </span>
                            @endif
                        </a>
                    @endif
                        
                @endforeach
            </div>
                        
            <div class="flex flex-wrap gap-4 mt-5 pt-4 border-t border-gray-100">
                <div class="flex items-center gap-2">
                    <span class="w-3 h-3 rounded bg-green-500"></span>
                    <span class="text-xs text-gray-600">Sudah lengkap</span>
                </div>
                        
                <div class="flex items-center gap-2">
                    <span class="w-3 h-3 rounded bg-amber-400"></span>
                    <span class="text-xs text-gray-600">Sebagian diperiksa</span>
                </div>
                        
                <div class="flex items-center gap-2">
                    <span class="w-3 h-3 rounded bg-gray-300"></span>
                    <span class="text-xs text-gray-600">Belum diperiksa</span>
                </div>
            </div>
                        
        </div>

        {{-- FILTER --}}
        <form method="GET" action="{{ route('daily-checks.index') }}"
              class="bg-white p-4 rounded-xl shadow-sm flex flex-col sm:flex-row gap-3">

            <div>
                <label class="block text-sm text-gray-600 mb-1">Tanggal</label>
                <input type="date" name="date" value="{{ $date }}"
                       class="rounded-lg border-gray-300 w-full">
            </div>

            <div>
                <label class="block text-sm text-gray-600 mb-1">Kubikal</label>
                <select name="cubicle" class="rounded-lg border-gray-300 w-full">
                    <option value="">Semua Kubikal</option>
                    @foreach ($cubicles as $item)
                        <option value="{{ $item }}" @selected($cubicle === $item)>
                            {{ $item }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="flex items-end gap-2">
                <button class="px-4 py-2 bg-indigo-600 text-white rounded-lg">
                    Filter
                </button>

                <a href="{{ route('daily-checks.index') }}"
                   class="px-4 py-2 border rounded-lg text-center">
                    Reset
                </a>
            </div>
        </form>

        {{-- KETERANGAN HARIAN --}}
        @if ($report)
            <div class="bg-white rounded-xl shadow-sm p-5 space-y-3">
                <h3 class="font-semibold text-gray-800">
                    Keterangan Pemeriksaan Harian
                </h3>

                @if ($report->explanation)
                    <p class="text-sm text-gray-700 whitespace-pre-line">
                        {{ $report->explanation }}
                    </p>
                @else
                    <p class="text-sm text-green-700">
                        Target pemeriksaan 5 agen telah tercapai.
                    </p>
                @endif

                <div class="text-xs text-gray-500 border-t pt-3">
                    Laporan dikirim oleh:
                    <span class="font-semibold text-gray-700">
                        {{ $report->submitter?->name ?? '-' }}
                    </span>
                </div>
            </div>
        @endif


        {{-- TABEL --}}
        <div class="bg-white rounded-xl shadow-sm overflow-hidden">
            <div class="p-4 border-b">
                <h3 class="font-semibold text-gray-800">
                    Hasil Pemeriksaan — {{ \Carbon\Carbon::parse($date)->format('d M Y') }}
                </h3>
                <p class="text-sm text-gray-500 mt-1">
                    {{ $agents->count() }} agen telah diperiksa dari target 5 agen.
                </p>
            </div>

            @if ($agents->isNotEmpty())
                <div class="overflow-x-auto">
                    <table class="min-w-[850px] w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600">No</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600">Nama Agen</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600">Extension</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600">Kubikal</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600">Kondisi</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600">Catatan Kerusakan</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600">Pemeriksa</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-100">
                            @foreach ($agents as $agent)
                                @php
                                    $check = $agent->dailyChecks->first();
                                @endphp

                                <tr class="hover:bg-gray-50">
                                    <td class="px-4 py-3 text-sm">{{ $loop->iteration }}</td>

                                    <td class="px-4 py-3 text-sm font-medium text-gray-800">
                                        {{ $agent->name }}
                                    </td>

                                    <td class="px-4 py-3 text-sm">
                                        {{ $agent->extension ?: '-' }}
                                    </td>

                                    <td class="px-4 py-3 text-sm">
                                        {{ $agent->cubicle ?: '-' }}
                                    </td>

                                    <td class="px-4 py-3 text-sm">
                                        @if ($check?->status === 'ok')
                                            <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-700">
                                                OK / Normal
                                            </span>
                                        @else
                                            <span class="px-2 py-1 text-xs rounded-full bg-red-100 text-red-700">
                                                Bermasalah
                                            </span>
                                        @endif
                                    </td>

                                    <td class="px-4 py-3 text-sm">
                                        {{ $check?->damage_note ?: '-' }}
                                    </td>

                                    <td class="px-4 py-3 text-sm">
                                        {{ $check?->examiner?->name ?: '-' }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="p-10 text-center">
                    <p class="text-gray-500 font-medium">
                        Belum ada pemeriksaan pada tanggal ini.
                    </p>
                    <p class="text-sm text-gray-400 mt-1">
                        Hasil pemeriksaan akan tampil setelah IT mengirim laporan.
                    </p>
                </div>
            @endif
        </div>

    </div>
</x-app-layout>
