<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'IT Helpdesk') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        [x-cloak] { display: none !important; }
    </style>
</head>

<body class="font-sans antialiased text-slate-800">

<div x-data="{ sidebarOpen: false }"
     class="min-h-screen bg-slate-50 lg:flex">

    @include('layouts.navigation')

    <!-- Mobile Overlay -->
    <div x-cloak
         x-show="sidebarOpen"
         @click="sidebarOpen = false"
         class="fixed inset-0 z-40 bg-slate-950/50 lg:hidden">
    </div>

    <!-- Main Content -->
    <div class="min-w-0 flex-1 lg:ml-72">

        <!-- Topbar -->
        <header class="sticky top-0 z-30 flex h-16 items-center justify-between border-b border-slate-200 bg-white/95 px-4 backdrop-blur sm:px-6 lg:px-8">

            <div class="flex items-center gap-3">
                <button @click="sidebarOpen = true"
                        class="rounded-lg p-2 text-slate-600 hover:bg-slate-100 lg:hidden"
                        aria-label="Buka menu">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor"
                         viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>

                <div>
                    <p class="text-xs text-slate-400">IT HELPDESK</p>
                    <p class="text-sm font-semibold text-slate-800">
                        Sistem Layanan IT
                    </p>
                </div>
            </div>

            <div class="flex items-center gap-3">
                <div class="hidden text-right sm:block">
                    <p class="text-sm font-semibold text-slate-800">
                        {{ Auth::user()->name }}
                    </p>
                    <p class="text-xs text-slate-500">
                        {{ ucfirst(Auth::user()->role) }}
                    </p>
                </div>

                <div class="flex h-9 w-9 items-center justify-center rounded-full bg-indigo-100 font-bold text-indigo-700">
                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                </div>
            </div>
        </header>

        <!-- Page Heading -->
        @isset($header)
            <div class="border-b border-slate-200 bg-white px-4 py-5 sm:px-6 lg:px-8">
                {{ $header }}
            </div>
        @endisset

        <!-- Page Content -->
        <main class="min-w-0 p-4 sm:p-6 lg:p-8">
            {{ $slot }}
        </main>

    </div>
</div>

<!-- Toast Notification -->
<div id="toast"
     class="hidden fixed right-4 top-4 z-[60] w-[calc(100%-2rem)] max-w-sm rounded-xl border border-slate-200 border-l-4 border-l-indigo-600 bg-white p-4 shadow-xl">
    <p class="font-semibold text-slate-800" id="toast-title"></p>
    <p class="mt-1 text-sm text-slate-600" id="toast-body"></p>
    <a id="toast-link" href="#"
       class="mt-2 inline-block text-sm font-semibold text-indigo-600">
        Buka tiket
    </a>
</div>

<!-- Real-time Notification -->
<script>
document.addEventListener('DOMContentLoaded', () => {
    if (!window.Echo) return;

    if ('Notification' in window && Notification.permission === 'default') {
        Notification.requestPermission();
    }

    const notify = (title, body, url) => {
        document.getElementById('toast-title').textContent = title;
        document.getElementById('toast-body').textContent = body;
        document.getElementById('toast-link').href = url;

        const toast = document.getElementById('toast');
        toast.classList.remove('hidden');

        setTimeout(() => toast.classList.add('hidden'), 8000);

        if ('Notification' in window && Notification.permission === 'granted') {
            new Notification(title, { body: body });
        }

        if (location.pathname === '/tickets') {
            setTimeout(() => location.reload(), 1500);
        }
    };

    @can('it')
    window.Echo.private('it-support').listen('.ticket.created', (e) => {
        notify(
            `[${e.priority.toUpperCase()}] Tiket baru ${e.ticket_number ?? '#' + e.id} dari ${e.reporter}`,
            `${e.category}: ${e.trouble}`,
            e.url
        );
    });
    @endcan

    window.Echo.private('user.{{ auth()->id() }}').listen('.ticket.updated', (e) => {
        notify(`Update tiket #${e.id}`, e.message, e.url);
    });
});
</script>

</body>
</html>
