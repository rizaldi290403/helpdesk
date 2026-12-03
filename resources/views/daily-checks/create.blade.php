<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="font-semibold text-xl text-gray-800">
                Daily Check IT
            </h2>
            <p class="text-sm text-gray-500">
                Pemeriksaan maksimal 5 komputer agen setiap pagi
            </p>
        </div>
    </x-slot>

    <div class="py-8 max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-5">

        @if ($errors->any())
            <div class="p-4 bg-red-50 text-red-700 rounded-lg">
                <p class="font-semibold">Ada input yang perlu diperbaiki:</p>
                <ul class="list-disc list-inside text-sm mt-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('daily-checks.store') }}"
              class="space-y-5" id="dailyCheckForm">
            @csrf

            <div class="bg-white p-5 rounded-xl shadow-sm">
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Tanggal Pemeriksaan
                </label>
                <input type="date" name="check_date"
                       value="{{ old('check_date', $date) }}"
                       required
                       class="rounded-lg border-gray-300 w-full sm:w-64">
            </div>

            <div class="bg-white p-5 rounded-xl shadow-sm space-y-4">
                <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-3">
                    <div>
                        <h3 class="font-semibold text-gray-800">
                            Agen yang Diperiksa
                        </h3>
                        <p class="text-sm text-gray-500 mt-1">
                            Pilih maksimal 5 agen yang datang lebih awal.
                        </p>
                    </div>

                    <span id="agentCounter"
                          class="text-sm font-semibold text-indigo-600">
                        0 / 5 Agen
                    </span>
                </div>

                <div id="agentRows" class="space-y-4"></div>

                <button type="button" id="addAgent"
                    class="px-4 py-2 border border-indigo-600 text-indigo-600 rounded-lg hover:bg-indigo-50 text-sm font-medium">
                    + Tambah Agen
                </button>

                @if ($agents->isEmpty())
                    <p class="text-sm text-red-600">
                        Belum ada agen aktif. Tambahkan melalui Master Data Agen.
                    </p>
                @endif
            </div>

            <div class="bg-white p-5 rounded-xl shadow-sm space-y-3">
                <div>
                    <h3 class="font-semibold text-gray-800">
                        Keterangan Pemeriksaan Harian
                    </h3>
                    <p class="text-sm text-gray-500 mt-1">
                        Wajib diisi jika jumlah agen yang diperiksa kurang dari 5.
                    </p>
                </div>

                <textarea name="explanation" id="explanation"
                    rows="3" maxlength="2000"
                    placeholder="Contoh: Hanya 3 agen yang hadir lebih awal. Dua komputer agen lainnya belum dapat diperiksa karena agennya belum datang."
                    class="w-full rounded-lg border-gray-300 text-sm">{{ old('explanation') }}</textarea>

                <p id="explanationHint" class="text-xs text-amber-600">
                    Keterangan wajib diisi jika pemeriksaan kurang dari 5 agen.
                </p>
            </div>

            <div class="flex flex-col sm:flex-row gap-3">
                <button type="submit"
                    id="submitButton"
                    class="px-6 py-3 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 font-medium disabled:opacity-50">
                    Simpan Pemeriksaan
                </button>

                <a href="{{ route('daily-checks.index') }}"
                   class="px-6 py-3 border rounded-lg text-center">
                    Batal
                </a>
            </div>
        </form>
    </div>

    @php
        $agentOptions = $agents->map(function ($agent) {
            return [
                'id' => $agent->id,
                'name' => $agent->name,
                'extension' => $agent->extension,
                'cubicle' => $agent->cubicle,
            ];
        })->values();
    @endphp

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const agents = @json($agentOptions);

            const oldChecks = @json(old('checks', []));

            const rows = document.getElementById('agentRows');
            const addButton = document.getElementById('addAgent');
            const counter = document.getElementById('agentCounter');
            const explanation = document.getElementById('explanation');
            const hint = document.getElementById('explanationHint');
            const submitButton = document.getElementById('submitButton');

            let count = 0;

            function updateForm() {
                const selected = [...rows.querySelectorAll('.agent-select')]
                    .map(select => select.value)
                    .filter(Boolean);

                const total = rows.children.length;

                counter.textContent = `${total} / 5 Agen`;
                addButton.disabled = total >= 5 || agents.length === 0;
                addButton.classList.toggle('opacity-50', addButton.disabled);

                rows.querySelectorAll('.agent-select').forEach(select => {
                    const current = select.value;

                    [...select.options].forEach(option => {
                        if (!option.value) return;
                        option.disabled = selected.includes(option.value)
                            && option.value !== current;
                    });
                });

                if (total < 5) {
                    hint.textContent = 'Keterangan wajib diisi karena jumlah agen kurang dari 5.';
                    hint.className = 'text-xs text-amber-600';
                } else {
                    hint.textContent = 'Target 5 agen tercapai. Keterangan boleh dikosongkan.';
                    hint.className = 'text-xs text-green-600';
                }
            }

            function addRow(old = {}) {
                if (rows.children.length >= 5) return;

                const index = count++;

                const card = document.createElement('div');
                card.className = 'border border-gray-200 rounded-xl p-4 space-y-3';

                const options = agents.map(agent => `
                    <option value="${agent.id}"
                        ${String(old.agent_id ?? '') === String(agent.id) ? 'selected' : ''}>
                        ${escapeHtml(agent.name)}
                        ${agent.extension ? ' - Ext. ' + escapeHtml(agent.extension) : ''}
                        ${agent.cubicle ? ' - ' + escapeHtml(agent.cubicle) : ''}
                    </option>
                `).join('');

                card.innerHTML = `
                    <div class="flex justify-between items-center">
                        <span class="font-semibold text-sm text-gray-700">
                            Agen ${rows.children.length + 1}
                        </span>
                        <button type="button"
                            class="remove-agent text-sm text-red-600 hover:text-red-800">
                            Hapus
                        </button>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Nama Agen
                        </label>
                        <select name="checks[${index}][agent_id]"
                            required
                            class="agent-select w-full rounded-lg border-gray-300 text-sm">
                            <option value="">-- Pilih Agen --</option>
                            ${options}
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Kondisi Komputer
                        </label>
                        <select name="checks[${index}][status]"
                            required
                            class="w-full rounded-lg border-gray-300 text-sm">
                            <option value="">-- Pilih Kondisi --</option>
                            <option value="ok" ${old.status === 'ok' ? 'selected' : ''}>
                                OK / Normal
                            </option>
                            <option value="problem" ${old.status === 'problem' ? 'selected' : ''}>
                                Bermasalah
                            </option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Catatan Kerusakan
                        </label>
                        <textarea name="checks[${index}][damage_note]"
                            rows="2" maxlength="2000"
                            placeholder="Isi jika ditemukan masalah..."
                            class="w-full rounded-lg border-gray-300 text-sm">${escapeHtml(old.damage_note ?? '')}</textarea>
                    </div>
                `;

                rows.appendChild(card);

                card.querySelector('.remove-agent').addEventListener('click', () => {
                    card.remove();
                    refreshNumbers();
                    updateForm();
                });

                card.querySelector('.agent-select').addEventListener('change', updateForm);

                refreshNumbers();
                updateForm();
            }

            function refreshNumbers() {
                [...rows.children].forEach((card, index) => {
                    card.querySelector('span').textContent = `Agen ${index + 1}`;
                });
            }

            function escapeHtml(value) {
                return String(value).replace(/[&<>"']/g, char => ({
                    '&': '&amp;',
                    '<': '&lt;',
                    '>': '&gt;',
                    '"': '&quot;',
                    "'": '&#039;'
                })[char]);
            }

            addButton.addEventListener('click', () => addRow());

            oldChecks.forEach(check => addRow(check));

            if (rows.children.length === 0 && agents.length > 0) {
                addRow();
            }

            document.getElementById('dailyCheckForm').addEventListener('submit', function (event) {
                const total = rows.children.length;
                const selected = [...rows.querySelectorAll('.agent-select')]
                    .map(select => select.value)
                    .filter(Boolean);

                if (total === 0 || selected.length !== total) {
                    event.preventDefault();
                    alert('Pilih agen pada setiap baris pemeriksaan.');
                    return;
                }

                if (new Set(selected).size !== selected.length) {
                    event.preventDefault();
                    alert('Agen yang sama tidak boleh dipilih lebih dari satu kali.');
                    return;
                }

                if (total < 5 && !explanation.value.trim()) {
                    event.preventDefault();
                    alert('Mohon isi keterangan karena agen yang diperiksa kurang dari 5 orang.');
                    explanation.focus();
                    return;
                }

                submitButton.disabled = true;
                submitButton.textContent = 'Menyimpan...';
            });

            updateForm();
        });
    </script>
</x-app-layout>
