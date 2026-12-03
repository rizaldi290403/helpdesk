<div>
    <label class="block text-sm font-medium text-gray-700">Nama</label>
    <input type="text" name="name" value="{{ old('name', $user?->name) }}" required
        class="mt-1 w-full rounded-md border-gray-300 shadow-sm">
    @error('name') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
</div>

<div>
    <label class="block text-sm font-medium text-gray-700">Email</label>
    <input type="email" name="email" value="{{ old('email', $user?->email) }}" required
        class="mt-1 w-full rounded-md border-gray-300 shadow-sm">
    @error('email') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
</div>

<div>
    <label class="block text-sm font-medium text-gray-700">Role</label>
    <select name="role" class="mt-1 w-full rounded-md border-gray-300 shadow-sm">
        @foreach ([
            'user' => 'User (pelapor)',
            'it' => 'IT',
            'admin' => 'Admin',
            'supervisor' => 'Supervisor',
        ] as $value => $label)
            <option value="{{ $value }}" @selected(old('role', $user?->role ?? 'user') === $value)>{{ $label }}</option>
        @endforeach
    </select>
    @error('role') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
</div>

<div>
    <label class="block text-sm font-medium text-gray-700">Nomor WhatsApp</label>
    <input type="text" name="phone" value="{{ old('phone', $user?->phone) }}" placeholder="08123456789"
        class="mt-1 w-full rounded-md border-gray-300 shadow-sm">
    @error('phone') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
</div>

<div>
    <label class="block text-sm font-medium text-gray-700">
        Password {{ $user ? '(kosongkan kalau tidak diganti)' : '' }}
    </label>
    <input type="password" name="password" {{ $user ? '' : 'required' }}
        class="mt-1 w-full rounded-md border-gray-300 shadow-sm">
    @error('password') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
</div>