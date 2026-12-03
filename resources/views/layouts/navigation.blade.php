<aside
    class="fixed inset-y-0 left-0 z-50 flex w-72 -translate-x-full flex-col bg-slate-950 text-white transition-transform duration-300 lg:translate-x-0"
    :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
>
    <!-- Logo -->
    <div class="flex h-20 items-center gap-3 border-b border-white/10 px-6">
        <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-indigo-600">
            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                      d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
            </svg>
        </div>

        <div>
            <h1 class="text-lg font-bold tracking-wide">IT HELPDESK</h1>
            <p class="text-xs text-slate-400">Support Management System</p>
        </div>

        <button @click="sidebarOpen = false"
                class="ml-auto rounded-lg p-2 text-slate-400 hover:bg-white/10 lg:hidden"
                aria-label="Tutup menu">
            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round"
                      stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </button>
    </div>

    <!-- User Information -->
    <div class="mx-4 mt-6 rounded-xl border border-white/10 bg-white/5 p-4">
        <div class="flex items-center gap-3">
            <div class="flex h-10 w-10 items-center justify-center rounded-full bg-indigo-600 font-bold">
                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
            </div>

            <div class="min-w-0">
                <p class="truncate text-sm font-semibold">{{ Auth::user()->name }}</p>
                <p class="mt-1 text-xs capitalize text-slate-400">
                    {{ Auth::user()->role }}
                </p>
            </div>
        </div>
    </div>

    <!-- Navigation -->
    <nav class="mt-7 flex-1 space-y-2 overflow-y-auto px-4">
        <p class="mb-3 px-3 text-xs font-semibold uppercase tracking-widest text-slate-500">
            Menu Utama
        </p>

        <a href="{{ route('dashboard') }}"
           @click="sidebarOpen = false"
           class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-medium transition
           {{ request()->routeIs('dashboard') ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-950/30' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                      d="M3 10.5L12 3l9 7.5V20a1 1 0 01-1 1h-5v-6H9v6H4a1 1 0 01-1-1v-9.5z"/>
            </svg>
            Dashboard
        </a>

        <a href="{{ route('tickets.index') }}"
           @click="sidebarOpen = false"
           class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-medium transition
           {{ request()->routeIs('tickets.*') ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-950/30' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                      d="M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01"/>
            </svg>
            Tiket IT
        </a>
        @can('daily-check-view')
            <a href="{{ route('daily-checks.index') }}"
               @click="sidebarOpen = false"
               class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-medium transition
               {{ request()->routeIs('daily-checks.*') ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-950/30' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                          d="M8 3v3m8-3v3M4 9h16M5 5h14a1 1 0 011 1v13a1 1 0 01-1 1H5a1 1 0 01-1-1V6a1 1 0 011-1zm3 8h3m-3 4h6"/>
                </svg>
                Daily Check IT
            </a>

            <a href="{{ route('admin.preventive-maintenances.index') }}"
               @click="sidebarOpen = false"
               class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-medium transition
               {{ request()->routeIs('admin.preventive-maintenances.*') ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-950/30' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                          d="M8 3v3m8-3v3M4 9h16M5 5h14a1 1 0 011 1v13H4V6a1 1 0 011-1zm3 8h3m-3 4h3"/>
                </svg>
                Preventive Maintenance
            </a>

        @endcan

        @can('admin')
            <p class="mb-3 mt-8 px-3 text-xs font-semibold uppercase tracking-widest text-slate-500">
                Administrasi
            </p>

            <a href="{{ route('admin.users.index') }}"
               @click="sidebarOpen = false"
               class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-medium transition
               {{ request()->routeIs('admin.users.*') ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-950/30' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                          d="M16 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2m6-10a4 4 0 100-8 4 4 0 000 8zm10 10v-2a4 4 0 00-3-3.87M16 3.13a4 4 0 010 7.75"/>
                </svg>
                Kelola User
            </a>
            <a href="{{ route('admin.agents.index') }}"
               @click="sidebarOpen = false"
               class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-medium transition
               {{ request()->routeIs('admin.agents.*') ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-950/30' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                          d="M17 20h5v-2a4 4 0 00-5.5-3.87M9 20H2v-2a4 4 0 014-4h6a4 4 0 014 4v2H9zm0-10a4 4 0 100-8 4 4 0 000 8zm8-1a3 3 0 10-2-5.3"/>
                </svg>
                Manajemen Agen
            </a>
            <a href="{{ route('admin.assets.index') }}"
               @click="sidebarOpen = false"
               class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-medium transition
               {{ request()->routeIs('admin.assets.*') ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-950/30' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                          d="M3 7l9-4 9 4-9 4-9-4zm0 5l9 4 9-4M3 17l9 4 9-4"/>
                </svg>
                Manajemen Aset
            </a>
        @endcan
    </nav>

    <!-- Bottom Menu -->
    <div class="border-t border-white/10 p-4">
        <a href="{{ route('profile.edit') }}"
           @click="sidebarOpen = false"
           class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm text-slate-300 transition hover:bg-white/10 hover:text-white">
            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                      d="M12 15.5a3.5 3.5 0 100-7 3.5 3.5 0 000 7zM19.4 15a1.7 1.7 0 00.34 1.88l.06.06-1.7 2.94-.08-.02a1.7 1.7 0 00-1.79.52l-.05.07h-3.4l-.05-.07a1.7 1.7 0 00-1.79-.52l-.08.02-1.7-2.94.06-.06A1.7 1.7 0 009.6 15l-.02-.08-2.94-1.7.02-.08a1.7 1.7 0 00-.52-1.79l-.07-.05v-3.4l.07-.05a1.7 1.7 0 00.52-1.79l-.02-.08 2.94-1.7.06.06a1.7 1.7 0 001.88.34l.08-.02 1.7-2.94.08.02a1.7 1.7 0 001.79-.52l.05-.07h3.4l.05.07a1.7 1.7 0 001.79.52l.08-.02 1.7 2.94-.06.06A1.7 1.7 0 0019.4 9l.02.08 2.94 1.7-.02.08a1.7 1.7 0 00.52 1.79l.07.05v3.4l-.07.05a1.7 1.7 0 00-.52 1.79l.02.08-2.94 1.7z"/>
            </svg>
            Pengaturan Profil
        </a>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit"
                    class="mt-1 flex w-full items-center gap-3 rounded-xl px-4 py-3 text-left text-sm text-red-300 transition hover:bg-red-500/10 hover:text-red-200">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                          d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-7.5a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 006 21h7.5a2.25 2.25 0 002.25-2.25V15M18 15l3-3m0 0l-3-3m3 3H9"/>
                </svg>
                Keluar
            </button>
        </form>

        <p class="mt-4 text-center text-xs text-slate-600">
            IT Helpdesk &copy; {{ date('Y') }}
        </p>
    </div>
</aside>
