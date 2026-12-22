<x-public-layout title="Form Peminjaman Alat - Lab Komputer PTIK UNS">
    @php
        // Hanya alat aktif yang stok baiknya masih ada yang bisa diajukan.
        $tools = $inventories->filter(fn ($i) => $i->is_active && $i->qty_baik > 0);
        $oldItems = old('items', [['inventory_id' => '', 'quantity' => 1]]);
        $nextIndex = max(array_map('intval', array_keys($oldItems)) ?: [-1]) + 1;
        $today = now()->toDateString();
    @endphp

    <div class="mx-auto max-w-3xl px-4">
        <x-error-summary />

        <form action="{{ route('loans.store') }}" method="POST" id="loan-form" class="space-y-5">
            @csrf

            {{-- 1. DATA PEMINJAM --}}
            <section class="form-card">
                <header class="form-card-head">
                    <span class="stat-icon indigo"><x-icon name="user" /></span>
                    <div>
                        <h2>Data Peminjam</h2>
                        <p>Isi sesuai identitas resmi agar mudah diverifikasi petugas.</p>
                    </div>
                </header>

                <fieldset>
                    <legend class="field-label">Jenis peminjam</legend>
                    <div class="choice-grid">
                        @foreach (['mahasiswa' => 'Mahasiswa', 'dosen' => 'Dosen', 'staf' => 'Staf'] as $value => $label)
                            <label class="choice">
                                <input type="radio" name="borrower_type" value="{{ $value }}" required @checked(old('borrower_type') === $value)>
                                <span>{{ $label }}</span>
                            </label>
                        @endforeach
                    </div>
                    @error('borrower_type') <p class="field-error">{{ $message }}</p> @enderror
                </fieldset>

                <div class="mt-5 grid gap-5 sm:grid-cols-2">
                    <div class="sm:col-span-2">
                        <label for="borrower_name" class="field-label">Nama lengkap</label>
                        <input type="text" name="borrower_name" id="borrower_name" value="{{ old('borrower_name') }}"
                               maxlength="100" autocomplete="name" required class="field-input">
                        @error('borrower_name') <p class="field-error">{{ $message }}</p> @enderror
                    </div>

                    <div id="nim-group" hidden>
                        <label for="nim" class="field-label">NIM</label>
                        <input type="text" name="nim" id="nim" value="{{ old('nim') }}" maxlength="20" class="field-input">
                        @error('nim') <p class="field-error">{{ $message }}</p> @enderror
                    </div>

                    <div id="nip-group" hidden>
                        <label for="nip" class="field-label">NIP</label>
                        <input type="text" name="nip" id="nip" value="{{ old('nip') }}" maxlength="30" class="field-input">
                        @error('nip') <p class="field-error">{{ $message }}</p> @enderror
                    </div>

                    <div id="contact-group" class="sm:col-span-2">
                        <label for="contact" class="field-label">Kontak</label>
                        <input type="text" name="contact" id="contact" value="{{ old('contact') }}"
                               maxlength="30" placeholder="No. HP, WhatsApp, atau email" required class="field-input">
                        @error('contact') <p class="field-error">{{ $message }}</p> @enderror
                    </div>
                </div>
            </section>

            {{-- 2. JADWAL DAN KEPERLUAN --}}
            <section class="form-card">
                <header class="form-card-head">
                    <span class="stat-icon amber"><x-icon name="clock" /></span>
                    <div>
                        <h2>Jadwal dan Keperluan</h2>
                        <p>Tentukan kapan alat diambil dan kapan akan dikembalikan.</p>
                    </div>
                </header>

                <div class="grid gap-5 sm:grid-cols-2">
                    <div>
                        <label for="loan_date" class="field-label">Tanggal pinjam</label>
                        <input type="date" name="loan_date" id="loan_date" value="{{ old('loan_date', $today) }}"
                               min="{{ $today }}" required class="field-input">
                        @error('loan_date') <p class="field-error">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="expected_return_date" class="field-label">Rencana kembali</label>
                        <input type="date" name="expected_return_date" id="expected_return_date"
                               value="{{ old('expected_return_date') }}" min="{{ old('loan_date', $today) }}" required class="field-input">
                        @error('expected_return_date') <p class="field-error">{{ $message }}</p> @enderror
                    </div>

                    <div class="sm:col-span-2">
                        <label for="purpose" class="field-label">Keperluan peminjaman</label>
                        <textarea name="purpose" id="purpose" rows="3" maxlength="500" required class="field-input"
                                  placeholder="Contoh: praktikum Jaringan Komputer kelas A">{{ old('purpose') }}</textarea>
                        @error('purpose') <p class="field-error">{{ $message }}</p> @enderror
                    </div>
                </div>
            </section>

            {{-- 3. DAFTAR ALAT --}}
            <section class="form-card">
                <header class="form-card-head">
                    <span class="stat-icon green"><x-icon name="box" /></span>
                    <div>
                        <h2>Alat yang Dipinjam</h2>
                        <p>Bisa lebih dari satu alat dalam satu pengajuan.</p>
                    </div>
                </header>

                @if ($tools->isEmpty())
                    <div class="empty-state">Belum ada alat yang tersedia untuk dipinjam saat ini. Silakan hubungi petugas laboratorium.</div>
                @else
                    <div id="items-container" class="space-y-3">
                        @foreach ($oldItems as $index => $item)
                            @include('loans._item', ['index' => $index, 'item' => $item])
                        @endforeach
                    </div>

                    <button type="button" id="add-item-btn" class="add-item">
                        <x-icon name="plus" /> Tambah alat
                    </button>

                    {{-- Cetakan baris baru, disalin oleh JavaScript di bawah --}}
                    <template id="item-template">
                        @include('loans._item', ['index' => '__INDEX__', 'item' => ['inventory_id' => '', 'quantity' => 1]])
                    </template>
                @endif
                @error('items') <p class="field-error">{{ $message }}</p> @enderror
            </section>

            <div class="form-submit">
                <p>Pastikan data sudah benar. Nomor peminjaman muncul setelah pengajuan dikirim.</p>
                <button type="submit" @disabled($tools->isEmpty())
                        class="rounded-md bg-indigo-600 px-6 py-3 text-sm text-white hover:bg-indigo-700 disabled:cursor-not-allowed disabled:opacity-50">
                    Kirim Pengajuan
                </button>
            </div>
        </form>
    </div>

    <script>
        // --- NIM untuk mahasiswa, NIP untuk dosen dan staf ---
        const form = document.getElementById('loan-form');

        function toggleIdentifier() {
            const type = form.querySelector('[name="borrower_type"]:checked')?.value;
            const show = { nim: type === 'mahasiswa', nip: type === 'dosen' || type === 'staf' };

            for (const [field, visible] of Object.entries(show)) {
                document.getElementById(`${field}-group`).hidden = !visible;
                document.getElementById(field).required = visible;
            }
            document.getElementById('contact-group').classList.toggle('sm:col-span-2', !type);
        }
        form.querySelectorAll('[name="borrower_type"]').forEach((radio) => radio.addEventListener('change', toggleIdentifier));
        toggleIdentifier();

        // --- Tanggal kembali tidak boleh sebelum tanggal pinjam ---
        const loanDate = document.getElementById('loan_date');
        const returnDate = document.getElementById('expected_return_date');
        loanDate.addEventListener('change', () => { returnDate.min = loanDate.value; });

        // --- Daftar alat ---
        const container = document.getElementById('items-container');
        if (container) {
            const template = document.getElementById('item-template');
            const addButton = document.getElementById('add-item-btn');
            let nextIndex = {{ $nextIndex }};

            function refreshRows() {
                const rows = [...container.querySelectorAll('.item-row')];
                const selects = rows.map((row) => row.querySelector('select'));
                const chosen = selects.map((select) => select.value).filter(Boolean);

                rows.forEach((row, i) => {
                    const select = selects[i];
                    const quantity = row.querySelector('input[type="number"]');
                    const stock = select.selectedOptions[0]?.dataset.stock;

                    // Alat yang sudah dipilih di baris lain tidak bisa dipilih lagi
                    [...select.options].forEach((option) => {
                        option.disabled = option.value !== '' && option.value !== select.value && chosen.includes(option.value);
                    });

                    if (stock) { quantity.max = stock; } else { quantity.removeAttribute('max'); }
                    row.querySelector('.item-stock').textContent = stock ? `Tersedia ${stock} unit` : '';
                    row.querySelector('.remove-item-btn').disabled = rows.length === 1;
                });

                addButton.hidden = rows.length >= {{ $tools->count() }};
            }

            addButton?.addEventListener('click', () => {
                container.insertAdjacentHTML('beforeend', template.innerHTML.replaceAll('__INDEX__', nextIndex++));
                refreshRows();
                container.lastElementChild.querySelector('select').focus();
            });
            container.addEventListener('change', refreshRows);
            container.addEventListener('click', (event) => {
                const button = event.target.closest('.remove-item-btn');
                if (!button) return;
                button.closest('.item-row').remove();
                refreshRows();
            });
            refreshRows();
        }
    </script>
</x-public-layout>
