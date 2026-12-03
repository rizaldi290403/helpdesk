<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    Manajemen Aset IT
                </h2>
                <p class="text-sm text-gray-500 mt-1">
                    Kelola dan pantau inventaris perangkat IT kantor.
                </p>
            </div>

            <a href="{{ route('admin.assets.create') }}"
                class="inline-flex items-center justify-center px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 text-sm font-semibold">
                + Tambah Aset
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-5">

            @if (session('success'))
                <div class="p-4 rounded-lg bg-green-50 text-green-700 border border-green-200">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
                <form method="GET" action="{{ route('admin.assets.index') }}"
                    class="flex flex-col sm:flex-row gap-3">
                    <input type="text" name="search" value="{{ $search }}"
                        placeholder="Cari kode, nama aset, merek, lokasi, agen..."
                        class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">

                    <div class="flex gap-2">
                        <button type="submit"
                            class="px-5 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700">
                            Cari
                        </button>

                        <a href="{{ route('admin.assets.index') }}"
                            class="px-5 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200">
                            Reset
                        </a>
                    </div>
                </form>
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="p-5 border-b border-gray-100">
                    <h3 class="font-semibold text-gray-800">Daftar Inventaris</h3>
                    <p class="text-sm text-gray-500 mt-1">
                        Total {{ $assets->total() }} aset terdaftar
                    </p>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Aset</th>
                                <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Kategori</th>
                                <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Lokasi / Agen</th>
                                <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Status</th>
                                <th class="px-5 py-3 text-right text-xs font-semibold text-gray-500 uppercase">Aksi</th>
                            </tr>
                        </thead>

                        <tbody class="bg-white divide-y divide-gray-100">
                            @forelse ($assets as $asset)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-5 py-4">
                                        <div class="font-semibold text-gray-800">
                                            {{ $asset->name }}
                                        </div>
                                        <div class="text-xs text-indigo-600 font-medium mt-1">
                                            {{ $asset->asset_code }}
                                        </div>
                                        <div class="text-xs text-gray-500 mt-1">
                                            {{ $asset->brand ?? '-' }}
                                            {{ $asset->model ?? '' }}
                                        </div>
                                    </td>

                                    <td class="px-5 py-4 text-sm text-gray-700">
                                        {{ $asset->category }}
                                        <div class="text-xs text-gray-400 mt-1">
                                            SN: {{ $asset->serial_number ?? '-' }}
                                        </div>
                                    </td>

                                    <td class="px-5 py-4 text-sm text-gray-700">
                                        {{ $asset->location ?? '-' }}
                                        <div class="text-xs text-gray-500 mt-1">
                                            {{ $asset->agent?->name ?? 'Belum ditugaskan' }}
                                        </div>
                                    </td>

                                    <td class="px-5 py-4">
                                        @php
                                            $statusStyles = [
                                                'active' => 'bg-green-100 text-green-700',
                                                'damaged' => 'bg-red-100 text-red-700',
                                                'maintenance' => 'bg-yellow-100 text-yellow-700',
                                                'retired' => 'bg-gray-100 text-gray-600',
                                            ];

                                            $statusLabels = [
                                                'active' => 'Aktif',
                                                'damaged' => 'Rusak',
                                                'maintenance' => 'Maintenance',
                                                'retired' => 'Pensiun',
                                            ];
                                        @endphp

                                        <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-semibold {{ $statusStyles[$asset->status] ?? 'bg-gray-100 text-gray-600' }}">
                                            {{ $statusLabels[$asset->status] ?? ucfirst($asset->status) }}
                                        </span>
                                    </td>


                                    <td class="px-5 py-4 text-right whitespace-nowrap">
                                        <div class="flex items-center justify-end gap-3">
                                            <a href="{{ route('admin.assets.maintenances.index', $asset) }}"
                                                class="text-emerald-600 hover:text-emerald-800 text-sm font-semibold">
                                                Riwayat
                                            </a>

                                            <a href="{{ route('admin.assets.edit', $asset) }}"
                                                class="text-indigo-600 hover:text-indigo-800 text-sm font-semibold">
                                                Edit
                                            </a>

                                            <form action="{{ route('admin.assets.destroy', $asset) }}"
                                                method="POST" class="inline"
                                                onsubmit="return confirm('Yakin ingin menghapus aset ini?')">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                    class="text-red-600 hover:text-red-800 text-sm font-semibold">
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-5 py-12 text-center">
                                        <div class="text-gray-400 text-4xl mb-3">📦</div>
                                        <p class="font-semibold text-gray-700">
                                            Belum ada data aset
                                        </p>
                                        <p class="text-sm text-gray-500 mt-1">
                                            Silakan tambahkan inventaris perangkat IT.
                                        </p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="p-5 border-t border-gray-100">
                    {{ $assets->links() }}
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
