<div>
    <label class="block text-sm font-medium text-gray-700">Nama Agen</label>
    <input type="text" name="name"
        value="{{ old('name', $agent?->name) }}"
        required maxlength="255"
        class="mt-1 w-full rounded-md border-gray-300 shadow-sm">

    @error('name')
        <p class="text-sm text-red-600">{{ $message }}</p>
    @enderror
</div>

<div>
    <label class="block text-sm font-medium text-gray-700">Extension</label>
    <input type="text" name="extension"
        value="{{ old('extension', $agent?->extension) }}"
        maxlength="50"
        class="mt-1 w-full rounded-md border-gray-300 shadow-sm">

    @error('extension')
        <p class="text-sm text-red-600">{{ $message }}</p>
    @enderror
</div>

<div>
    <label class="block text-sm font-medium text-gray-700">Nomor Kubikal</label>
    <input type="text" name="cubicle"
        value="{{ old('cubicle', $agent?->cubicle) }}"
        maxlength="50"
        placeholder="Contoh: K28"
        class="mt-1 w-full rounded-md border-gray-300 shadow-sm">

    @error('cubicle')
        <p class="text-sm text-red-600">{{ $message }}</p>
    @enderror
</div>

@if ($agent)
    <div class="flex items-center gap-2">
        <input type="hidden" name="is_active" value="0">
        <input type="checkbox" name="is_active" value="1"
            @checked(old('is_active', $agent->is_active))
            class="rounded border-gray-300 text-indigo-600">

        <label class="text-sm text-gray-700">Agen aktif</label>
    </div>
@endif
