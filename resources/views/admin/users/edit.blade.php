<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Edit User</h2>
    </x-slot>

    <div class="py-8 max-w-2xl mx-auto sm:px-6 lg:px-8">
        <form method="POST" action="{{ route('admin.users.update', $user) }}" class="bg-white p-6 shadow sm:rounded-lg space-y-4">
            @csrf
            @method('PUT')
            @include('admin.users._form', ['user' => $user])

            <div class="flex gap-3">
                <button class="px-4 py-2 bg-indigo-600 text-white rounded-md">Simpan</button>
                <a href="{{ route('admin.users.index') }}" class="px-4 py-2 border rounded-md">Batal</a>
            </div>
        </form>
    </div>
</x-app-layout>