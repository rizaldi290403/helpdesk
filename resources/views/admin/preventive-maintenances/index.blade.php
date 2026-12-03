<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h2 class="font-bold text-2xl text-slate-800">
                    Jadwal Preventive Maintenance
                </h2>
                <p class="text-sm text-slate-500 mt-1">
                    Kelola jadwal perawatan rutin seluruh aset IT.
                </p>
            </div>

            <a href="{{ route('admin.preventive-maintenances.create') }}"
                class="inline-flex items-center justify-center px-5 py-2.5 bg-indigo-600 text-white rounded-xl font-semibold text-sm hover:bg-indigo-700 shadow-sm">
                + Buat Jadwal
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            @if(session('success'))
                <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 px-5 py-3 rounded-xl">
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="bg-red-50 border border-red-200 text-red-700 px-5 py-3 rounded-xl">
                    <ul class="list-disc pl-5">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-5">
                <form method="GET" action="{{ route('admin.preventive-maintenances.index') }}"
                    class="flex flex-col sm:flex-row gap-3">

                    <input type="text" name="search"
                        value="{{ request('search') }}"
                        placeholder="Cari nama jadwal, kode aset, atau nama aset..."
                        class="w-full rounded-xl border-slate-300 focus:border-indigo-500 focus:ring-indigo-500">

                    <button type="submit"
                        class="px-6 py-2.5 bg-slate-900 text-white rounded-xl font-semibold hover:bg-slate-700">
                        Cari
                    </button>

                    <a href="{{ route('admin.preventive-maintenances.index') }}"
                        class="px-6 py-2.5 bg-slate-100 text-slate-600 rounded-xl font-semibold text-center hover:bg-slate-200">
                        Reset
                    </a>
                </form>
            </div>

            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">

                <div class="p-5 border-b border-slate-100">
                    <h3 class="font-bold text-lg text-slate-800">Daftar Jadwal Perawatan</h3>
                    <p class="text-sm text-slate-500 mt-1">
                        Total {{ $maintenances->total() }} jadwal terdaftar.
                    </p>
                </div>

                @forelse($maintenances as $maintenance)
                    <div class="p-5 border-b border-slate-100 last:border-0 hover:bg-slate-50/70 transition">
                        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">

                            <div class="flex-1 min-w-0">
                                <div class="flex flex-wrap items-center gap-2 mb-2">
                                    <h4 class="font-bold text-slate-800">
                                        {{ $maintenance->title }}
                                    </h4>

                                    @php
                                        $statusStyle = [
                                            'scheduled' => 'bg-blue-100 text-blue-700',
                                            'in_progress' => 'bg-amber-100 text-amber-700',
                                            'completed' => 'bg-emerald-100 text-emerald-700',
                                            'postponed' => 'bg-red-100 text-red-700',
                                        ];

                                        $statusLabel = [
                                            'scheduled' => 'Terjadwal',
                                            'in_progress' => 'Sedang Dikerjakan',
                                            'completed' => 'Selesai',
                                            'postponed' => 'Ditunda',
                                        ];
                                    @endphp

                                    <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $statusStyle[$maintenance->status] ?? 'bg-slate-100 text-slate-600' }}">
                                        {{ $statusLabel[$maintenance->status] ?? $maintenance->status }}
                                    </span>
                                </div>

                                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3 text-sm">
                                    <div>
                                        <p class="text-slate-400 text-xs">Aset</p>
                                        <p class="font-semibold text-slate-700">
                                            {{ $maintenance->asset?->name ?? '-' }}
                                        </p>
                                        <p class="text-xs text-slate-500">
                                            {{ $maintenance->asset?->asset_code ?? '-' }}
                                        </p>
                                    </div>

                                    <div>
                                        <p class="text-slate-400 text-xs">Tanggal Jadwal</p>
                                        <p class="font-semibold text-slate-700">
                                            {{ $maintenance->scheduled_date?->format('d M Y') ?? '-' }}
                                        </p>
                                    </div>

                                    <div>
                                        <p class="text-slate-400 text-xs">Teknisi</p>
                                        <p class="font-semibold text-slate-700">
                                            {{ $maintenance->technician?->name ?? 'Belum ditentukan' }}
                                        </p>
                                    </div>

                                    <div>
                                        <p class="text-slate-400 text-xs">Frekuensi</p>
                                        <p class="font-semibold text-slate-700">
                                            @switch($maintenance->frequency)
                                                @case('monthly') Bulanan @break
                                                @case('quarterly') 3 Bulanan @break
                                                @case('semi_annual') 6 Bulanan @break
                                                @case('annual') Tahunan @break
                                                @default -
                                            @endswitch
                                        </p>
                                    </div>

                                    @if($maintenance->completed_at)
                                        <div>
                                            <p class="text-slate-400 text-xs">Tanggal Selesai</p>
                                            <p class="font-semibold text-emerald-700">
                                                {{ $maintenance->completed_at->format('d M Y') }}
                                            </p>
                                        </div>
                                    @endif
                                </div>

                                @if($maintenance->description)
                                    <p class="text-sm text-slate-500 mt-3">
                                        {{ $maintenance->description }}
                                    </p>
                                @endif
                            </div>

                            <div class="flex items-center gap-2">
                                <a href="{{ route('admin.preventive-maintenances.edit', $maintenance) }}"
                                    class="px-4 py-2 text-sm font-semibold text-indigo-600 bg-indigo-50 rounded-lg hover:bg-indigo-100">
                                    Edit
                                </a>

                                <form method="POST"
                                    action="{{ route('admin.preventive-maintenances.destroy', $maintenance) }}"
                                    onsubmit="return confirm('Yakin ingin menghapus jadwal ini?')">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                        class="px-4 py-2 text-sm font-semibold text-red-600 bg-red-50 rounded-lg hover:bg-red-100">
                                        Hapus
                                    </button>
                                </form>
                            </div>

                        </div>
                    </div>
                @empty
                    <div class="p-12 text-center">
                        <div class="text-4xl mb-3">🛠️</div>
                        <h3 class="font-bold text-slate-700">Belum Ada Jadwal Preventif</h3>
                        <p class="text-sm text-slate-500 mt-1">
                            Mulai buat jadwal perawatan rutin aset IT.
                        </p>
                    </div>
                @endforelse

                @if($maintenances->hasPages())
                    <div class="p-5 border-t border-slate-100">
                        {{ $maintenances->links() }}
                    </div>
                @endif

            </div>
        </div>
    </div>
</x-app-layout>
