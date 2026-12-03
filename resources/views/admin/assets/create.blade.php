<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Tambah Aset IT
            </h2>
            <p class="text-sm text-gray-500 mt-1">
                Daftarkan perangkat baru ke inventaris IT.
            </p>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">

            <form action="{{ route('admin.assets.store') }}" method="POST"
                class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 space-y-6">
                @csrf

                @if ($errors->any())
                    <div class="p-4 rounded-lg bg-red-50 border border-red-200 text-red-700">
                        <p class="font-semibold mb-2">Periksa kembali data berikut:</p>
                        <ul class="list-disc list-inside text-sm">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div>
                    <h3 class="font-semibold text-gray-800">Informasi Perangkat</h3>
                    <p class="text-sm text-gray-500 mt-1">Identitas dan spesifikasi aset.</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Kode Inventaris *
                        </label>
                        <input type="text" name="asset_code"
                            value="{{ old('asset_code') }}"
                            placeholder="Contoh: PC-001"
                            required
                            class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Nama Perangkat *
                        </label>
                        <input type="text" name="name"
                            value="{{ old('name') }}"
                            placeholder="Contoh: PC Telemarketing 01"
                            required
                            class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Kategori *
                        </label>
                        <select name="category" required
                            class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
                            <option value="">Pilih kategori</option>
                            @foreach (['PC', 'Laptop', 'Printer', 'Monitor', 'Headset', 'Keyboard', 'Mouse', 'Network', 'Lainnya'] as $category)
                                <option value="{{ $category }}" @selected(old('category') === $category)>
                                    {{ $category }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Merek
                        </label>
                        <input type="text" name="brand"
                            value="{{ old('brand') }}"
                            placeholder="Contoh: Lenovo"
                            class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Model
                        </label>
                        <input type="text" name="model"
                            value="{{ old('model') }}"
                            placeholder="Contoh: ThinkCentre M720"
                            class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Serial Number
                        </label>
                        <input type="text" name="serial_number"
                            value="{{ old('serial_number') }}"
                            placeholder="Nomor seri perangkat"
                            class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Tanggal Pembelian
                        </label>
                        <input type="date" name="purchase_date"
                            value="{{ old('purchase_date') }}"
                            class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Lokasi / Kubikal
                        </label>
                        <input type="text" name="location"
                            value="{{ old('location') }}"
                            placeholder="Contoh: Kubikal A1"
                            class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
                    </div>
                </div>

                <div class="border-t border-gray-100 pt-5">
                    <h3 class="font-semibold text-gray-800">Penempatan dan Kondisi</h3>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Agen Pengguna
                        </label>
                        <select name="agent_id"
                            class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
                            <option value="">Belum ditugaskan</option>
                            @foreach ($agents as $agent)
                                <option value="{{ $agent->id }}"
                                    @selected(old('agent_id') == $agent->id)>
                                    {{ $agent->name }}
                                    @if ($agent->cubicle)
                                        - {{ $agent->cubicle }}
                                    @endif
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Status Perangkat *
                        </label>
                        <select name="status" required
                            class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
                            <option value="active" @selected(old('status', 'active') === 'active')>
                                Aktif
                            </option>
                            <option value="damaged" @selected(old('status') === 'damaged')>
                                Rusak
                            </option>
                            <option value="maintenance" @selected(old('status') === 'maintenance')>
                                Maintenance
                            </option>
                            <option value="retired" @selected(old('status') === 'retired')>
                                Pensiun
                            </option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        Catatan
                    </label>
                    <textarea name="notes" rows="3"
                        placeholder="Catatan tambahan mengenai perangkat..."
                        class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">{{ old('notes') }}</textarea>
                </div>

                <div class="flex flex-col-reverse sm:flex-row sm:justify-end gap-3 border-t border-gray-100 pt-5">
                    <a href="{{ route('admin.assets.index') }}"
                        class="px-5 py-2.5 text-center rounded-lg bg-gray-100 text-gray-700 hover:bg-gray-200 font-medium">
                        Batal
                    </a>

                    <button type="submit"
                        class="px-5 py-2.5 rounded-lg bg-indigo-600 text-white hover:bg-indigo-700 font-semibold">
                        Simpan Aset
                    </button>
                </div>
            </form>

        </div>
    </div>
</x-app-layout>
