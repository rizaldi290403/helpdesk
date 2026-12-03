<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <h2 class="font-semibold text-xl text-gray-800">
                Master Data Agen
            </h2>

            <a href="{{ route('admin.agents.create') }}"
               class="px-4 py-2 bg-indigo-600 text-white rounded-lg text-center">
                + Tambah Agen
            </a>
        </div>
    </x-slot>

    <div class="py-8 max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white shadow-sm rounded-xl overflow-hidden">
            @if (session('status'))
                <div class="p-4 bg-green-50 text-green-700">
                    {{ session('status') }}
                </div>
            @endif

            @if (session('error'))
                <div class="p-4 bg-red-50 text-red-700">
                    {{ session('error') }}
                </div>
            @endif

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600">No</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600">Nama Agen</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600">Extension</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600">Kubikal</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600">Riwayat Check</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600">Status</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100">
                        @forelse ($agents as $agent)
                            <tr class="hover:bg-gray-50">
                                <td class="px-4 py-3 text-sm">
                                    {{ $agents->firstItem() + $loop->index }}
                                </td>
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
                                    {{ $agent->daily_checks_count }}
                                </td>
                                <td class="px-4 py-3 text-sm">
                                    @if ($agent->is_active)
                                        <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-700">
                                            Aktif
                                        </span>
                                    @else
                                        <span class="px-2 py-1 text-xs rounded-full bg-gray-100 text-gray-600">
                                            Nonaktif
                                        </span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-sm">
                                    <div class="flex flex-wrap gap-2">
                                        <a href="{{ route('admin.agents.edit', $agent) }}"
                                           class="text-indigo-600 hover:underline">
                                            Edit
                                        </a>

                                        @if ($agent->daily_checks_count === 0)
                                            <form method="POST"
                                                  action="{{ route('admin.agents.destroy', $agent) }}"
                                                  onsubmit="return confirm('Yakin ingin menghapus agen ini?')">
                                                @csrf
                                                @method('DELETE')

                                                <button class="text-red-600 hover:underline">
                                                    Hapus
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-4 py-8 text-center text-gray-500">
                                    Belum ada data agen.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="p-4">
                {{ $agents->links() }}
            </div>
        </div>
    </div>
</x-app-layout>
