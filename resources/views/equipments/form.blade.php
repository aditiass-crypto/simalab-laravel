<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Kode Alat *</label>
        <input type="text" name="code" value="{{ old('code', $equipment->code ?? '') }}" required
               class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm" placeholder="LAB-UKR-001">
    </div>
    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Nama Alat *</label>
        <input type="text" name="name" value="{{ old('name', $equipment->name ?? '') }}" required
               class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm" placeholder="Neraca Analitik">
    </div>
    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Kategori *</label>
        <select name="category_id" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            <option value="">-- Pilih Kategori --</option>
            @foreach($categories as $cat)
                <option value="{{ $cat->id }}" @selected(old('category_id', $equipment->category_id ?? '') == $cat->id)>{{ $cat->name }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Lokasi / Ruangan *</label>
        <select name="location_id" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            <option value="">-- Pilih Ruangan --</option>
            @foreach($locations as $loc)
                <option value="{{ $loc->id }}" @selected(old('location_id', $equipment->location_id ?? '') == $loc->id)>{{ $loc->name }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Merek</label>
        <input type="text" name="brand" value="{{ old('brand', $equipment->brand ?? '') }}"
               class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
    </div>
    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Model / Tipe</label>
        <input type="text" name="model" value="{{ old('model', $equipment->model ?? '') }}"
               class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
    </div>
    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Nomor Seri</label>
        <input type="text" name="serial_number" value="{{ old('serial_number', $equipment->serial_number ?? '') }}"
               class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
    </div>
    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Tanggal Pembelian</label>
        <input type="date" name="purchase_date" value="{{ old('purchase_date', isset($equipment->purchase_date) ? $equipment->purchase_date->format('Y-m-d') : '') }}"
               class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
    </div>
    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Harga Perolehan (Rp)</label>
        <input type="number" step="0.01" name="purchase_price" value="{{ old('purchase_price', $equipment->purchase_price ?? '') }}"
               class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
    </div>
    <div class="grid grid-cols-2 gap-3">
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Kondisi *</label>
            <select name="condition" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                @foreach(\App\Models\Equipment::CONDITIONS as $val => $label)
                    <option value="{{ $val }}" @selected(old('condition', $equipment->condition ?? 'baik') == $val)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Status *</label>
            <select name="status" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                @foreach(\App\Models\Equipment::STATUSES as $val => $label)
                    <option value="{{ $val }}" @selected(old('status', $equipment->status ?? 'aktif') == $val)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
    </div>
    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Interval Kalibrasi (bulan) *</label>
        <input type="number" min="1" name="calibration_interval_months" value="{{ old('calibration_interval_months', $equipment->calibration_interval_months ?? 12) }}" required
               class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
    </div>
    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Interval Perawatan (bulan) *</label>
        <input type="number" min="1" name="maintenance_interval_months" value="{{ old('maintenance_interval_months', $equipment->maintenance_interval_months ?? 6) }}" required
               class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
    </div>
    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Kalibrasi Terakhir</label>
        <input type="date" name="last_calibration_date" value="{{ old('last_calibration_date', isset($equipment->last_calibration_date) ? $equipment->last_calibration_date->format('Y-m-d') : '') }}"
               class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
    </div>
    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Kalibrasi Berikutnya</label>
        <input type="date" name="next_calibration_date" value="{{ old('next_calibration_date', isset($equipment->next_calibration_date) ? $equipment->next_calibration_date->format('Y-m-d') : '') }}"
               class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
    </div>
    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Perawatan Terakhir</label>
        <input type="date" name="last_maintenance_date" value="{{ old('last_maintenance_date', isset($equipment->last_maintenance_date) ? $equipment->last_maintenance_date->format('Y-m-d') : '') }}"
               class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
    </div>
    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Perawatan Berikutnya</label>
        <input type="date" name="next_maintenance_date" value="{{ old('next_maintenance_date', isset($equipment->next_maintenance_date) ? $equipment->next_maintenance_date->format('Y-m-d') : '') }}"
               class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
    </div>
    <div class="md:col-span-2">
        <label class="block text-sm font-medium text-slate-700 mb-1">Catatan</label>
        <textarea name="notes" rows="3" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">{{ old('notes', $equipment->notes ?? '') }}</textarea>
    </div>
</div>
