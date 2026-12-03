<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Laporan Berhasil - IT Helpdesk</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-100 flex items-center justify-center px-4 py-10">

    <main class="w-full max-w-xl">
        <div class="bg-white rounded-2xl shadow-xl shadow-slate-200/70 p-6 sm:p-8 text-center">

            <div class="mx-auto flex items-center justify-center w-20 h-20 rounded-full bg-green-100 text-green-600 mb-6">
                <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                        d="M5 13l4 4L19 7"/>
                </svg>
            </div>

            <h1 class="text-2xl sm:text-3xl font-bold text-slate-800">
                Laporan Berhasil Dikirim!
            </h1>

            <p class="text-slate-500 mt-3">
                Terima kasih, laporan Anda sudah diterima oleh tim IT.
            </p>

            <div class="mt-8 rounded-2xl border-2 border-dashed border-blue-200 bg-blue-50 p-5">
                <p class="text-sm font-medium text-blue-700">
                    Nomor Tiket Anda
                </p>

                <p id="ticketNumber" class="text-2xl sm:text-3xl font-bold text-blue-800 mt-2 tracking-wide">
                    {{ $ticket->ticket_number }}
                </p>

                <button
                    type="button"
                    onclick="copyTicketNumber()"
                    class="mt-4 inline-flex items-center gap-2 rounded-lg bg-white border border-blue-200 px-4 py-2 text-sm font-semibold text-blue-700 hover:bg-blue-100 transition"
                >
                    Salin Nomor Tiket
                </button>

                <p id="copyMessage" class="text-xs text-green-700 mt-2 hidden">
                    Nomor tiket berhasil disalin.
                </p>
            </div>

            <div class="text-left mt-7 space-y-4">
                <div>
                    <p class="text-xs text-slate-400 uppercase tracking-wide">Nama Pelapor</p>
                    <p class="font-semibold text-slate-800 mt-1">
                        {{ $ticket->reporter_name }}
                    </p>
                </div>

                <div>
                    <p class="text-xs text-slate-400 uppercase tracking-wide">Keterangan Kendala</p>
                    <p class="text-slate-700 mt-1 whitespace-pre-line">
                        {{ $ticket->trouble }}
                    </p>
                </div>

                <div>
                    <p class="text-xs text-slate-400 uppercase tracking-wide">Waktu Laporan</p>
                    <p class="text-slate-700 mt-1">
                        {{ $ticket->created_at->format('d-m-Y H:i') }}
                    </p>
                </div>
            </div>

            <div class="mt-8 rounded-xl bg-amber-50 border border-amber-200 p-4 text-sm text-amber-800 text-left">
                <strong>Simpan nomor tiket Anda.</strong>
                Nomor ini merupakan bukti bahwa laporan telah berhasil dikirim.
            </div>

            <a
                href="{{ route('tickets.public.create') }}"
                class="block w-full mt-7 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3.5 transition"
            >
                Buat Laporan Baru
            </a>

        </div>

        <p class="text-center text-xs text-slate-400 mt-6">
            IT Gogomedia Visindo &bull; Sistem Pelaporan Kendala
        </p>
    </main>

    <script>
        function copyTicketNumber() {
            const ticketNumber = document.getElementById('ticketNumber').innerText;

            navigator.clipboard.writeText(ticketNumber).then(() => {
                const message = document.getElementById('copyMessage');
                message.classList.remove('hidden');

                setTimeout(() => {
                    message.classList.add('hidden');
                }, 2500);
            });
        }
    </script>

</body>
</html>