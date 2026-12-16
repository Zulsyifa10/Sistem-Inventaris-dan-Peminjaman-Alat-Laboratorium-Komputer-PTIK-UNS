<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Peminjaman Alat Laboratorium</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 820px; margin: 32px auto; padding: 0 16px; color: #1f2937; }
        h1 { margin-bottom: 8px; }
        .subtitle { color: #6b7280; margin-bottom: 24px; }
        .card { border: 1px solid #d1d5db; border-radius: 8px; padding: 20px; margin-bottom: 20px; background: #fff; }
        .form-group { margin-bottom: 14px; }
        label { display: block; font-weight: 600; margin-bottom: 6px; }
        input, select, textarea { width: 100%; box-sizing: border-box; padding: 8px 10px; border: 1px solid #9ca3af; border-radius: 6px; font-size: 14px; }
        .item-row { display: grid; grid-template-columns: 1fr 130px auto; gap: 10px; align-items: center; margin-bottom: 10px; }
        .btn { padding: 9px 14px; border: none; border-radius: 6px; cursor: pointer; font-size: 14px; }
        .btn-primary { background: #2563eb; color: #fff; font-weight: 600; }
        .btn-secondary { background: #e5e7eb; color: #111827; }
        .btn-danger { background: #fee2e2; color: #991b1b; }
        .alert-error { background: #fef2f2; border: 1px solid #fca5a5; color: #991b1b; padding: 12px 16px; border-radius: 8px; margin-bottom: 20px; }
        .field-error { color: #dc2626; font-size: 13px; margin-top: 4px; }
        .hidden { display: none; }
    </style>
</head>
<body>
    <h1>Form Pengajuan Peminjaman Alat</h1>
    <p class="subtitle">Lengkapi data peminjam, jadwal peminjaman, dan daftar alat laboratorium yang ingin dipinjam.</p>

    @if ($errors->any())
        <div class="alert-error">
            <strong>Periksa kembali isian formulir:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('loans.store') }}" method="POST">
        @csrf

        <div class="card">
            <h2>Data Peminjam</h2>

            <div class="form-group">
                <label for="borrower_type">Jenis Peminjam</label>
                <select name="borrower_type" id="borrower_type" required>
                    <option value="">-- Pilih Jenis Peminjam --</option>
                    <option value="mahasiswa" @selected(old('borrower_type') === 'mahasiswa')>Mahasiswa</option>
                    <option value="dosen" @selected(old('borrower_type') === 'dosen')>Dosen</option>
                    <option value="staf" @selected(old('borrower_type') === 'staf')>Staf</option>
                </select>
                @error('borrower_type') <div class="field-error">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label for="borrower_name">Nama Lengkap</label>
                <input type="text" name="borrower_name" id="borrower_name" value="{{ old('borrower_name') }}" required>
                @error('borrower_name') <div class="field-error">{{ $message }}</div> @enderror
            </div>

            <div class="form-group" id="nim-group">
                <label for="nim">NIM</label>
                <input type="text" name="nim" id="nim" value="{{ old('nim') }}">
                @error('nim') <div class="field-error">{{ $message }}</div> @enderror
            </div>

            <div class="form-group" id="nip-group">
                <label for="nip">NIP</label>
                <input type="text" name="nip" id="nip" value="{{ old('nip') }}">
                @error('nip') <div class="field-error">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label for="contact">Kontak (No. HP / WhatsApp / Email)</label>
                <input type="text" name="contact" id="contact" value="{{ old('contact') }}" required>
                @error('contact') <div class="field-error">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="card">
            <h2>Jadwal & Keperluan</h2>

            <div class="form-group">
                <label for="loan_date">Tanggal Pinjam</label>
                <input type="date" name="loan_date" id="loan_date" value="{{ old('loan_date', now()->toDateString()) }}" min="{{ now()->toDateString() }}" required>
                @error('loan_date') <div class="field-error">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label for="expected_return_date">Tanggal Rencana Kembali</label>
                <input type="date" name="expected_return_date" id="expected_return_date" value="{{ old('expected_return_date') }}" required>
                @error('expected_return_date') <div class="field-error">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label for="purpose">Keperluan Peminjaman</label>
                <textarea name="purpose" id="purpose" rows="3" required>{{ old('purpose') }}</textarea>
                @error('purpose') <div class="field-error">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="card">
            <h2>Daftar Alat yang Dipinjam</h2>

            @php
                $oldItems = old('items', [['inventory_id' => '', 'quantity' => 1]]);
            @endphp

            <div id="items-container">
                @foreach ($oldItems as $index => $item)
                    <div class="item-row">
                        <select name="items[{{ $index }}][inventory_id]" required>
                            <option value="">-- Pilih Alat --</option>
                            @foreach ($inventories as $inventory)
                                @php
                                    $stock = $inventory->stock ?? $inventory->quantity ?? null;
                                @endphp
                                <option value="{{ $inventory->id }}" @selected((string) ($item['inventory_id'] ?? '') === (string) $inventory->id)>
                                    {{ $inventory->name }}@if(!is_null($stock)) (Stok: {{ $stock }})@endif
                                </option>
                            @endforeach
                        </select>

                        <input type="number" name="items[{{ $index }}][quantity]" min="1" value="{{ $item['quantity'] ?? 1 }}" required>

                        <button type="button" class="btn btn-danger remove-item-btn">Hapus</button>
                    </div>
                @endforeach
            </div>

            <button type="button" class="btn btn-secondary" id="add-item-btn">+ Tambah Alat</button>
        </div>

        <button type="submit" class="btn btn-primary">Kirim Pengajuan Peminjaman</button>
    </form>

    <script>
        const borrowerTypeSelect = document.getElementById('borrower_type');
        const nimGroup = document.getElementById('nim-group');
        const nipGroup = document.getElementById('nip-group');

        function toggleIdentifierField() {
            const type = borrowerTypeSelect.value;
            nimGroup.classList.toggle('hidden', type !== 'mahasiswa');
            nipGroup.classList.toggle('hidden', !['dosen', 'staf'].includes(type));
        }

        borrowerTypeSelect.addEventListener('change', toggleIdentifierField);
        toggleIdentifierField();

        const itemsContainer = document.getElementById('items-container');
        const addItemBtn = document.getElementById('add-item-btn');
        let itemIndex = {{ count($oldItems) }};

        function buildInventoryOptions() {
            return `
                <option value="">-- Pilih Alat --</option>
                @foreach ($inventories as $inventory)
                    @php $stock = $inventory->stock ?? $inventory->quantity ?? null; @endphp
                    <option value="{{ $inventory->id }}">{{ addslashes($inventory->name) }}@if(!is_null($stock)) (Stok: {{ $stock }})@endif</option>
                @endforeach
            `;
        }

        addItemBtn.addEventListener('click', () => {
            const row = document.createElement('div');
            row.className = 'item-row';
            row.innerHTML = `
                <select name="items[${itemIndex}][inventory_id]" required>${buildInventoryOptions()}</select>
                <input type="number" name="items[${itemIndex}][quantity]" min="1" value="1" required>
                <button type="button" class="btn btn-danger remove-item-btn">Hapus</button>
            `;
            itemsContainer.appendChild(row);
            itemIndex++;
        });

        itemsContainer.addEventListener('click', (event) => {
            if (!event.target.classList.contains('remove-item-btn')) return;
            const rows = itemsContainer.querySelectorAll('.item-row');
            if (rows.length > 1) {
                event.target.closest('.item-row').remove();
            }
        });
    </script>
</body>
</html>
