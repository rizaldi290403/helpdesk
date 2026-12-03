<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="font-bold text-2xl text-slate-800">Buat Jadwal Preventif</h2>
            <p class="text-sm text-slate-500 mt-1">
                Jadwalkan perawatan rutin perangkat IT.
            </p>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">

            <form method="POST" action="{{ route('admin.preventive-maintenances.store') }}"
                class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6 space-y-6">
                @csrf

                @if($errors->any())
                    <div class="bg-red-50 border border-red-200 text-red-700 rounded-xl p-4">
                        <ul class="list-disc pl-5 text-sm">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div>
                    <h3 class="font-bold text-lg text-slate-800">Informasi Perawatan</h3>
                    <p class="text-sm text-slate-500">Tentukan perangkat dan jenis perawatannya.</p>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Pilih Aset *</label>
                    <select name="asset_id" required
                        class="w-full rounded-xl border-slate-300 focus:border-indigo-500 focus:ring-indigo-500">
                        <option value="">-- Pilih Aset --</option>
                        @foreach($assets as $asset)
                            <option value="{{ $asset->id }}" @selected(old('asset_id') == $asset->id)>
                                {{ $asset->asset_code }} - {{ $asset->name }}
                                ({{ $asset->location ?? 'Lokasi belum diisi' }})
                            </option>
                        @endforeach
                    </select>
                    @error('asset_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Nama Perawatan *</label>
                    <input type="text" name="title" value="{{ old('title') }}" required
                        placeholder="Contoh: Pembersihan PC dan pengecekan kipas"
                        class="w-full rounded-xl border-slate-300 focus:border-indigo-500 focus:ring-indigo-500">
                    @error('title') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Deskripsi Perawatan</label>
                    <textarea name="description" rows="3"
                        placeholder="Jelaskan pekerjaan yang perlu dilakukan..."
                        class="w-full rounded-xl border-slate-300 focus:border-indigo-500 focus:ring-indigo-500">{{ old('description') }}</textarea>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">Tanggal Jadwal *</label>
                        <input type="date" name="scheduled_date" value="{{ old('scheduled_date') }}" required
                            class="w-full rounded-xl border-slate-300 focus:border-indigo-500 focus:ring-indigo-500">
                        @error('scheduled_date') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">Frekuensi *</label>
                        <select name="frequency" required
                            class="w-full rounded-xl border-slate-300 focus:border-indigo-500 focus:ring-indigo-500">
                            <option value="monthly" @selected(old('frequency', 'monthly') == 'monthly')>Bulanan</option>
                            <option value="quarterly" @selected(old('frequency') == 'quarterly')>3 Bulanan</option>
                            <option value="semi_annual" @selected(old('frequency') == 'semi_annual')>6 Bulanan</option>
                            <option value="annual" @selected(old('frequency') == 'annual')>Tahunan</option>
                        </select>
                    </div>
                </div>

                <div class="border-t border-slate-100 pt-5">
                    <h3 class="font-bold text-lg text-slate-800">Penanggung Jawab</h3>
                    <p class="text-sm text-slate-500 mb-4">Tentukan teknisi yang akan melakukan perawatan.</p>

                    <label class="block text-sm font-semibold text-slate-700 mb-2">Teknisi</label>
                    <select name="assigned_to"
                        class="w-full rounded-xl border-slate-300 focus:border-indigo-500 focus:ring-indigo-500">
                        <option value="">-- Belum Ditentukan --</option>
                        @foreach($technicians as $technician)
                            <option value="{{ $technician->id }}" @selected(old('assigned_to') == $technician->id)>
                                {{ $technician->name }} ({{ ucfirst($technician->role) }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Status Awal</label>
                    <select name="status"
                        class="w-full rounded-xl border-slate-300 focus:border-indigo-500 focus:ring-indigo-500">
                        <option value="scheduled" @selected(old('status', 'scheduled') == 'scheduled')>Terjadwal</option>
                        <option value="in_progress" @selected(old('status') == 'in_progress')>Sedang Dikerjakan</option>
                        <option value="completed" @selected(old('status') == 'completed')>Selesai</option>
                        <option value="postponed" @selected(old('status') == 'postponed')>Ditunda</option>
                    </select>
                </div>

                <div class="border-t border-slate-100 pt-5 flex flex-col-reverse sm:flex-row justify-end gap-3">
                    <a href="{{ route('admin.preventive-maintenances.index') }}"
                        class="px-5 py-2.5 rounded-xl bg-slate-100 text-slate-700 text-center font-semibold hover:bg-slate-200">
                        Batal
                    </a>

                    <button type="submit"
                        class="px-6 py-2.5 rounded-xl bg-indigo-600 text-white font-semibold hover:bg-indigo-700">
                        Simpan Jadwal
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
