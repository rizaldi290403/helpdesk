<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Lapor Kendala IT</h2>
    </x-slot>

    <div class="py-8 max-w-2xl mx-auto sm:px-6 lg:px-8">
        <form method="POST" action="{{ route('tickets.store') }}" class="bg-white p-6 shadow sm:rounded-lg space-y-4">
            @csrf

            <div>
                <label class="block text-sm font-medium text-gray-700">Kategori</label>
                <select name="category" required class="mt-1 w-full rounded-md border-gray-300 shadow-sm">
                    @foreach (\App\Models\Ticket::CATEGORIES as $c)
                        <option value="{{ $c }}" @selected(old('category') === $c)>{{ $c }}</option>
                    @endforeach
                </select>
                @error('category') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <span class="block text-sm font-medium text-gray-700">Prioritas</span>
                <div class="mt-1 flex gap-6">
                    @foreach (\App\Models\Ticket::PRIORITIES as $p)
                        <label class="inline-flex items-center gap-2">
                            <input type="radio" name="priority" value="{{ $p }}" @checked(old('priority', 'sedang') === $p)>
                            {{ ucfirst($p) }}
                        </label>
                    @endforeach
                </div>
                @error('priority') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="trouble" class="block text-sm font-medium text-gray-700">Ceritakan kendalanya</label>
                <textarea id="trouble" name="trouble" rows="5" required
                    class="mt-1 w-full rounded-md border-gray-300 shadow-sm"
                    placeholder="Contoh: Printer lantai 2 tidak bisa mencetak">{{ old('trouble') }}</textarea>
                @error('trouble') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <button class="px-4 py-2 bg-indigo-600 text-white rounded-md">Kirim ke IT</button>
        </form>
    </div>
</x-app-layout>