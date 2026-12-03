<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Lapor IT - IT Helpdesk</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-100 flex items-center justify-center px-4 py-10 relative">
    <main class="w-full max-w-2xl">

        {{-- Tombol Login --}}
        <div class="fixed top-5 right-5 z-50">
            <a href="{{ route('login') }}"
               class="inline-flex items-center gap-2 rounded-xl bg-white px-5 py-2.5
                      text-sm font-semibold text-blue-600 shadow-sm
                      border border-slate-200 hover:bg-blue-50
                      hover:border-blue-200 transition">

                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          stroke-width="2"
                          d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4m-4-4 4-4m0 0-4-4m4 4H3"/>
                </svg>

                Login
            </a>
        </div>
        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center w-16 h-16 rounded-2xl bg-blue-600 text-white text-3xl mb-4 shadow-lg shadow-blue-200">
                IT
            </div>

            <h1 class="text-3xl font-bold text-slate-800">
                IT Helpdesk
            </h1>

            <p class="text-slate-500 mt-2">
                Laporkan kendala perangkat atau layanan IT Anda.
            </p>
        </div>

        <div class="bg-white rounded-2xl shadow-xl shadow-slate-200/70 p-6 sm:p-8">
            <div class="mb-6">
                <h2 class="text-xl font-bold text-slate-800">
                    Form Laporan IT
                </h2>

                <p class="text-sm text-slate-500 mt-1">
                    Silakan isi nama dan jelaskan kendala yang sedang dialami.
                </p>
            </div>

            @if ($errors->any())
                <div class="mb-5 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                    <p class="font-semibold mb-1">Periksa kembali laporan Anda:</p>
                    <ul class="list-disc pl-5 space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('tickets.public.store') }}" class="space-y-5">
                @csrf

                <div>
                    <label for="reporter_name" class="block text-sm font-semibold text-slate-700 mb-2">
                        Nama Pelapor
                    </label>

                    <input
                        type="text"
                        id="reporter_name"
                        name="reporter_name"
                        value="{{ old('reporter_name') }}"
                        required
                        minlength="2"
                        maxlength="255"
                        placeholder="Masukkan nama lengkap"
                        class="w-full rounded-xl border border-slate-300 px-4 py-3 text-slate-800 placeholder-slate-400 focus:border-blue-500 focus:ring-2 focus:ring-blue-100 outline-none transition"
                    >
                </div>

                <div>
                    <label for="trouble" class="block text-sm font-semibold text-slate-700 mb-2">
                        Keterangan Kendala
                    </label>

                    <textarea
                        id="trouble"
                        name="trouble"
                        rows="6"
                        required
                        minlength="5"
                        maxlength="2000"
                        placeholder="Jelaskan kendala yang Anda alami secara detail..."
                        class="w-full rounded-xl border border-slate-300 px-4 py-3 text-slate-800 placeholder-slate-400 focus:border-blue-500 focus:ring-2 focus:ring-blue-100 outline-none transition resize-y"
                    >{{ old('trouble') }}</textarea>

                    <p class="text-xs text-slate-400 mt-2">
                        Minimal 5 karakter, maksimal 2.000 karakter.
                    </p>
                </div>

                <button
                    type="submit"
                    class="w-full rounded-xl bg-blue-600 hover:bg-blue-700 active:bg-blue-800 text-white font-semibold py-3.5 px-5 transition shadow-lg shadow-blue-200"
                >
                    Kirim Laporan
                </button>
            </form>
        </div>

        <p class="text-center text-xs text-slate-400 mt-6">
            IT Helpdesk &bull; Sistem Pelaporan Kendala IT
        </p>
    </main>

</body>
</html>