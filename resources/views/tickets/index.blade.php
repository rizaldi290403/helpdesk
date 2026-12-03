
<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    Tiket IT Support
                </h2>
                <p class="text-sm text-gray-500 mt-1">
                    Pusat laporan dan penanganan masalah IT
                </p>
            </div>

            @if ($isUser)
                <a href="{{ route('tickets.create') }}"
                   class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg text-sm font-semibold">
                    + Lapor Tiket
                </a>
            @endif
        </div>
    </x-slot>

    <div class="py-8 max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-5">

        @if (session('status'))
            <div class="p-4 bg-green-50 border border-green-200 text-green-800 rounded-lg">
                {{ session('status') }}
            </div>
        @endif

        @if ($isAdmin)
            <div class="bg-white p-5 shadow-sm sm:rounded-xl border border-gray-100">
                <h3 class="font-semibold text-gray-800 mb-3">
                    Unduh Laporan Tiket
                </h3>

                <form method="GET" action="{{ route('tickets.export') }}"
                      class="flex flex-wrap gap-3 items-end">
                    <div>
                        <label class="block text-sm text-gray-600 mb-1">Dari tanggal</label>
                        <input type="date" name="from" value="{{ request('from') }}"
                               class="rounded-lg border-gray-300 text-sm">
                    </div>

                    <div>
                        <label class="block text-sm text-gray-600 mb-1">Sampai tanggal</label>
                        <input type="date" name="to" value="{{ request('to') }}"
                               class="rounded-lg border-gray-300 text-sm">
                    </div>

                    <button type="submit"
                            class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg text-sm font-semibold">
                        Export Excel
                    </button>
                </form>
            </div>
        @endif

        <div class="bg-white shadow-sm sm:rounded-xl border border-gray-100 overflow-hidden">
            <div class="p-5 border-b border-gray-100">
                <h3 class="font-semibold text-gray-800">Daftar Tiket</h3>
                <p class="text-sm text-gray-500 mt-1">
                    @if ($isUser)
                        Riwayat laporan yang telah Anda buat.
                    @elseif ($isIt)
                        Semua laporan yang perlu ditangani tim IT.
                    @else
                        Data tiket untuk kebutuhan laporan dan administrasi.
                    @endif
                </p>
                <form method="GET" action="{{ route('tickets.index') }}"
                      class="mt-4 flex flex-col sm:flex-row gap-2">
                
                    <input
                        type="text"
                        name="search"
                        value="{{ $search }}"
                        placeholder="Cari nomor tiket, nama pelapor, atau kendala..."
                        class="w-full sm:max-w-md rounded-xl border-gray-300 text-sm focus:border-blue-500 focus:ring-blue-500"
                    >
                
                    <select
                        name="status"
                        class="w-full sm:w-48 rounded-xl border-gray-300 text-sm focus:border-blue-500 focus:ring-blue-500"
                    >
                        <option value="">Semua Status</option>
                        <option value="open" {{ $status === 'open' ? 'selected' : '' }}>
                            Menunggu
                        </option>
                        <option value="in_progress" {{ $status === 'in_progress' ? 'selected' : '' }}>
                            Diproses
                        </option>
                        <option value="resolved" {{ $status === 'resolved' ? 'selected' : '' }}>
                            Selesai
                        </option>
                    </select>
                
                    <button
                        type="submit"
                        class="px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-xl text-sm font-semibold"
                    >
                        Filter
                    </button>
                
                    @if ($search !== '' || $status !== '')
                        <a
                            href="{{ route('tickets.index') }}"
                            class="px-5 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-xl text-sm font-semibold text-center"
                        >
                            Reset
                        </a>
                    @endif
                </form>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-gray-50 text-left text-gray-600">
                        <tr>
                            <th class="p-3 whitespace-nowrap">Tanggal-Jam</th>
                            <th class="p-3 whitespace-nowrap">Nomor Tiket</th>
                            <th class="p-3">Pelapor</th>
                            <th class="p-3">Kategori</th>
                            <th class="p-3">Prioritas</th>
                            <th class="p-3 min-w-48">Trouble</th>
                            <th class="p-3">Status</th>
                            <th class="p-3 min-w-48">Penyelesaian</th>
                            <th class="p-3 whitespace-nowrap">Waktu Selesai</th>
                            <th class="p-3">IT</th>

                            @if ($isIt)
                                <th class="p-3">Aksi</th>
                            @endif
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100">
                        @forelse ($tickets as $t)
                            <tr class="align-top hover:bg-gray-50">
                                <td class="p-3 whitespace-nowrap text-gray-600">
                                    {{ $t->created_at->format('d/m/Y H:i') }}
                                </td>
                                
                                <td class="p-3 whitespace-nowrap">
                                    <span class="font-bold text-blue-700">
                                        {{ $t->ticket_number ?? '#' . $t->id }}
                                    </span>
                                </td>
                                
                                <td class="p-3 font-medium text-gray-800">
                                    {{ $t->reporter_name ?? $t->reporter?->name ?? '-' }}
                                </td>

                                <td class="p-3">
                                    {{ $t->category }}
                                </td>

                                <td class="p-3">
                                    <span class="inline-flex px-2 py-1 rounded-full text-xs font-semibold
                                        {{ $t->priority === 'tinggi'
                                            ? 'bg-red-100 text-red-700'
                                            : ($t->priority === 'sedang'
                                                ? 'bg-yellow-100 text-yellow-700'
                                                : 'bg-gray-100 text-gray-700') }}">
                                        {{ ucfirst($t->priority) }}
                                    </span>
                                </td>

                                <td class="p-3 text-gray-700 whitespace-pre-line">
                                    {{ $t->trouble }}
                                </td>

                                <td class="p-3">
                                    @if ($t->status === 'open')
                                        <span class="inline-flex px-2 py-1 rounded-full text-xs font-semibold bg-yellow-100 text-yellow-700">
                                            Menunggu
                                        </span>
                                    @elseif ($t->status === 'in_progress')
                                        <span class="inline-flex px-2 py-1 rounded-full text-xs font-semibold bg-blue-100 text-blue-700">
                                            Diproses
                                        </span>
                                    @elseif ($t->status === 'resolved')
                                        <span class="inline-flex px-2 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-700">
                                            Selesai
                                        </span>
                                    @else
                                        <span class="inline-flex px-2 py-1 rounded-full text-xs bg-gray-100 text-gray-700">
                                            {{ $t->status }}
                                        </span>
                                    @endif
                                </td>

                                <td class="p-3 text-gray-700 whitespace-pre-line">
                                    {{ $t->resolution ?: '-' }}
                                </td>

                                <td class="p-3 whitespace-nowrap text-gray-600">
                                    {{ $t->resolved_at?->format('d/m/Y H:i') ?? '-' }}
                                </td>

                                <td class="p-3 text-gray-700">
                                    {{ $t->handler?->name ?? '-' }}
                                </td>

                                @if ($isIt)
                                    <td class="p-3">
                                        @if ($t->status === 'open')
                                            <form method="POST"
                                                  action="{{ route('tickets.take', $t) }}">
                                                @csrf
                                                <button type="submit"
                                                        class="px-3 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg text-xs font-semibold whitespace-nowrap">
                                                    Ambil Tiket
                                                </button>
                                            </form>

                                        @elseif ($t->status === 'in_progress' && $t->handled_by === auth()->id())
                                            <form method="POST"
                                                  action="{{ route('tickets.resolve', $t) }}"
                                                  class="space-y-2">
                                                @csrf

                                                <textarea name="resolution" rows="3" required
                                                          maxlength="2000"
                                                          class="w-56 rounded-lg border-gray-300 text-sm"
                                                          placeholder="Tuliskan penyelesaian..."></textarea>

                                                <button type="submit"
                                                        class="px-3 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg text-xs font-semibold">
                                                    Selesaikan
                                                </button>
                                            </form>

                                        @elseif ($t->status === 'in_progress')
                                            <span class="text-xs text-gray-500">
                                                Ditangani IT lain
                                            </span>

                                        @else
                                            <span class="text-xs text-gray-400">-</span>
                                        @endif
                                    </td>
                                @endif
                            </tr>
                        @empty
                            <tr>
                                <td colspan="{{ $isIt ? 10 : 9 }}"
                                    class="p-8 text-center text-gray-500">
                                    <p class="font-medium">Belum ada tiket.</p>
                                    <p class="text-xs mt-1">Data tiket akan muncul di sini.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($tickets->hasPages())
                <div class="p-4 border-t border-gray-100">
                    {{ $tickets->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
