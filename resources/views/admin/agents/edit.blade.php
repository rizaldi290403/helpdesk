<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Edit Agen
        </h2>
    </x-slot>

    <div class="py-8 max-w-2xl mx-auto sm:px-6 lg:px-8">
        <form method="POST"
              action="{{ route('admin.agents.update', $agent) }}"
              class="bg-white p-6 shadow-sm rounded-xl space-y-5">
            @csrf
            @method('PUT')

            @include('admin.agents._form', ['agent' => $agent])

            <div class="flex flex-col sm:flex-row gap-3">
                <button type="submit"
                    class="px-5 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700">
                    Simpan Perubahan
                </button>

                <a href="{{ route('admin.agents.index') }}"
                    class="px-5 py-2 border rounded-lg text-center">
                    Batal
                </a>
            </div>
        </form>
    </div>
</x-app-layout>
