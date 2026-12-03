<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-xl font-bold text-slate-800">Tambah Maintenance</h2>
            <p class="mt-1 text-sm text-slate-500">
                {{ $asset->asset_code }} — {{ $asset->name }}
            </p>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8">

            <form method="POST"
                  action="{{ route('admin.assets.maintenances.store', $asset) }}"
                  class="space-y-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                @csrf

                <div class="border-b border-slate-100 pb-4">
                    <h3 class="font-bold text-slate-800">Informasi Kerusakan</h3>
                    <p class="mt-1 text-sm text-slate-500">
                        Catat masalah yang ditemukan pada aset.
                    </p>
                </div>

                <div class="grid gap-5 sm:grid-cols-2">
                    <div>
                        <label class="mb-2 block text-sm font-semibold text-slate-700">
                            Tanggal Laporan *
                        </label>
                        <input type="date" name="reported_at"
                               value="{{ old('reported_at', now()->toDateString()) }}"
                               required
                               class="w-full rounded-xl border-slate-300 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                        @error('reported_at')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-semibold text-slate-700">
                            Judul Kerusakan *
                        </label>
                        <input type="text" name="title"
                               value="{{ old('title') }}"
                               placeholder="Contoh: Komputer tidak bisa booting"
                               required
                               class="w-full rounded-xl border-slate-300 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                        @error('title')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <label class="mb-2 block text-sm font-semibold text-slate-700">
                        Deskripsi Kerusakan *
                    </label>
                    <textarea name="problem_description" rows="4" required
                              placeholder="Jelaskan kondisi dan gejala kerusakan..."
                              class="w-full rounded-xl border-slate-300 text-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('problem_description') }}</textarea>
                    @error('problem_description')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="border-b border-slate-100 pb-4 pt-2">
                    <h3 class="font-bold text-slate-800">Penanganan IT</h3>
                    <p class="mt-1 text-sm text-slate-500">
                        Informasi teknisi dan proses perbaikan.
                    </p>
                </div>

                <div>
                    <label class="mb-2 block text-sm font-semibold text-slate-700">
                        Tindakan yang Dilakukan
                    </label>
                    <textarea name="action_taken" rows="3"
                              placeholder="Contoh: Membersihkan RAM dan memasang ulang..."
                              class="w-full rounded-xl border-slate-300 text-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('action_taken') }}</textarea>
                    @error('action_taken')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid gap-5 sm:grid-cols-2">
                    <div>
                        <label class="mb-2 block text-sm font-semibold text-slate-700">
                            Teknisi Penanganan
                        </label>
                        <select name="handled_by"
                                class="w-full rounded-xl border-slate-300 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                            <option value="">Pilih teknisi</option>
                            @foreach($technicians as $technician)
                                <option value="{{ $technician->id }}"
                                    @selected(old('handled_by') == $technician->id)>
                                    {{ $technician->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('handled_by')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-semibold text-slate-700">
                            Status Maintenance *
                        </label>
                        <select name="status" required
                                class="w-full rounded-xl border-slate-300 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                            <option value="pending" @selected(old('status', 'pending') == 'pending')>
                                Menunggu
                            </option>
                            <option value="in_progress" @selected(old('status') == 'in_progress')>
                                Sedang Dikerjakan
                            </option>
                            <option value="completed" @selected(old('status') == 'completed')>
                                Selesai
                            </option>
                        </select>
                        @error('status')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-semibold text-slate-700">
                            Tanggal Selesai
                        </label>
                        <input type="date" name="completed_at"
                               value="{{ old('completed_at') }}"
                               class="w-full rounded-xl border-slate-300 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                        @error('completed_at')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-semibold text-slate-700">
                            Biaya Perbaikan (Rp)
                        </label>
                        <input type="number" name="cost" min="0" step="0.01"
                               value="{{ old('cost', 0) }}"
                               placeholder="0"
                               class="w-full rounded-xl border-slate-300 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                        @error('cost')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <label class="mb-2 block text-sm font-semibold text-slate-700">
                        Catatan Tambahan
                    </label>
                    <textarea name="notes" rows="3"
                              placeholder="Catatan lain jika diperlukan..."
                              class="w-full rounded-xl border-slate-300 text-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('notes') }}</textarea>
                    @error('notes')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex flex-col-reverse gap-3 border-t border-slate-100 pt-5 sm:flex-row sm:justify-end">
                    <a href="{{ route('admin.assets.maintenances.index', $asset) }}"
                       class="rounded-xl border border-slate-300 px-5 py-3 text-center text-sm font-semibold text-slate-600 hover:bg-slate-50">
                        Batal
                    </a>

                    <button type="submit"
                            class="rounded-xl bg-indigo-600 px-6 py-3 text-sm font-semibold text-white shadow-lg shadow-indigo-200 hover:bg-indigo-700">
                        Simpan Maintenance
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
