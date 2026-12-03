<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-xl font-bold text-slate-800">
                    Riwayat Maintenance Aset
                </h2>
                <p class="text-sm text-slate-500">
                    {{ $asset->asset_code }} — {{ $asset->name }}
                </p>
            </div>

            <a href="{{ route('admin.assets.maintenances.create', $asset) }}"
               class="inline-flex items-center justify-center rounded-xl bg-indigo-600 px-5 py-3 text-sm font-semibold text-white shadow-lg shadow-indigo-200 transition hover:bg-indigo-700">
                + Tambah Maintenance
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">

            @if(session('success'))
                <div class="rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-sm font-medium text-emerald-700">
                    {{ session('success') }}
                </div>
            @endif

            <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <div class="border-b border-slate-100 px-6 py-5">
                    <h3 class="font-bold text-slate-800">Daftar Riwayat Perbaikan</h3>
                    <p class="mt-1 text-sm text-slate-500">
                        Catatan kerusakan dan tindakan perbaikan aset.
                    </p>
                </div>

                @forelse($maintenances as $maintenance)
                    <div class="border-b border-slate-100 p-6 last:border-0">
                        <div class="flex flex-col justify-between gap-4 md:flex-row">
                            <div class="min-w-0 flex-1">
                                <div class="flex flex-wrap items-center gap-3">
                                    <h4 class="font-bold text-slate-800">
                                        {{ $maintenance->title }}
                                    </h4>

                                    @php
                                        $statusStyle = match($maintenance->status) {
                                            'pending' => 'bg-amber-100 text-amber-700',
                                            'in_progress' => 'bg-blue-100 text-blue-700',
                                            'completed' => 'bg-emerald-100 text-emerald-700',
                                            default => 'bg-slate-100 text-slate-600',
                                        };
                                    @endphp

                                    <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $statusStyle }}">
                                        {{ match($maintenance->status) {
                                            'pending' => 'Menunggu',
                                            'in_progress' => 'Sedang Dikerjakan',
                                            'completed' => 'Selesai',
                                            default => ucfirst($maintenance->status),
                                        } }}
                                    </span>
                                </div>

                                <p class="mt-3 text-sm text-slate-600">
                                    {{ $maintenance->problem_description }}
                                </p>

                                @if($maintenance->action_taken)
                                    <div class="mt-3 rounded-xl bg-slate-50 p-4">
                                        <p class="text-xs font-bold uppercase tracking-wide text-slate-500">
                                            Tindakan IT
                                        </p>
                                        <p class="mt-1 text-sm text-slate-700">
                                            {{ $maintenance->action_taken }}
                                        </p>
                                    </div>
                                @endif

                                <div class="mt-4 grid grid-cols-1 gap-3 text-sm sm:grid-cols-3">
                                    <div>
                                        <p class="text-xs text-slate-400">Tanggal Laporan</p>
                                        <p class="font-medium text-slate-700">
                                            {{ $maintenance->reported_at->format('d/m/Y') }}
                                        </p>
                                    </div>

                                    <div>
                                        <p class="text-xs text-slate-400">Tanggal Selesai</p>
                                        <p class="font-medium text-slate-700">
                                            {{ $maintenance->completed_at?->format('d/m/Y') ?? '-' }}
                                        </p>
                                    </div>

                                    <div>
                                        <p class="text-xs text-slate-400">Teknisi</p>
                                        <p class="font-medium text-slate-700">
                                            {{ $maintenance->technician?->name ?? 'Belum ditentukan' }}
                                        </p>
                                    </div>
                                </div>

                                <p class="mt-3 text-sm font-semibold text-slate-700">
                                    Biaya:
                                    Rp {{ number_format((float) $maintenance->cost, 0, ',', '.') }}
                                </p>
                            </div>

                            <div class="flex shrink-0 items-start gap-2">
                                <a href="{{ route('admin.assets.maintenances.edit', [$asset, $maintenance]) }}"
                                   class="rounded-lg bg-indigo-50 px-4 py-2 text-sm font-semibold text-indigo-700 hover:bg-indigo-100">
                                    Edit
                                </a>

                                <form method="POST"
                                      action="{{ route('admin.assets.maintenances.destroy', [$asset, $maintenance]) }}"
                                      onsubmit="return confirm('Yakin ingin menghapus riwayat maintenance ini?')">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="rounded-lg bg-red-50 px-4 py-2 text-sm font-semibold text-red-600 hover:bg-red-100">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="px-6 py-16 text-center">
                        <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-slate-100 text-3xl">
                            🔧
                        </div>
                        <h3 class="mt-4 font-bold text-slate-800">
                            Belum Ada Riwayat Maintenance
                        </h3>
                        <p class="mt-2 text-sm text-slate-500">
                            Riwayat kerusakan dan perbaikan aset akan muncul di sini.
                        </p>
                    </div>
                @endforelse

                @if($maintenances->hasPages())
                    <div class="border-t border-slate-100 px-6 py-4">
                        {{ $maintenances->links() }}
                    </div>
                @endif
            </div>

            <a href="{{ route('admin.assets.index') }}"
               class="inline-flex items-center text-sm font-semibold text-slate-600 hover:text-indigo-600">
                ← Kembali ke Manajemen Aset
            </a>
        </div>
    </div>
</x-app-layout>
