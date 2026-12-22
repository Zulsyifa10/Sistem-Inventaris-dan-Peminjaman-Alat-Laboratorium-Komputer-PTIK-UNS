{{-- Satu baris alat pada form peminjaman. Dipakai untuk baris awal dan cetakan baris baru. --}}
<div class="item-row">
    <div class="item-tool">
        <label for="item-{{ $index }}" class="field-label">Nama alat</label>
        <select name="items[{{ $index }}][inventory_id]" id="item-{{ $index }}" required class="field-input">
            <option value="">Pilih alat</option>
            @foreach ($tools as $tool)
                <option value="{{ $tool->id }}" data-stock="{{ $tool->qty_baik }}" @selected((string) ($item['inventory_id'] ?? '') === (string) $tool->id)>{{ $tool->name }} ({{ $tool->code }})</option>
            @endforeach
        </select>
        <p class="item-stock" aria-live="polite"></p>
        @error("items.$index.inventory_id") <p class="field-error">{{ $message }}</p> @enderror
    </div>

    <div class="item-qty">
        <label for="qty-{{ $index }}" class="field-label">Jumlah</label>
        <input type="number" name="items[{{ $index }}][quantity]" id="qty-{{ $index }}" min="1"
               value="{{ $item['quantity'] ?? 1 }}" required class="field-input">
        @error("items.$index.quantity") <p class="field-error">{{ $message }}</p> @enderror
    </div>

    <button type="button" class="remove-item-btn">Hapus</button>
</div>
