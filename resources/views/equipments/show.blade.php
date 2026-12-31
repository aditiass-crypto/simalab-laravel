@extends('layouts.app')

@section('title', $equipment->name)
@section('header', $equipment->name)

@section('header_actions')
    <a href="{{ route('equipments.edit', $equipment) }}" class="px-3.5 py-2 rounded-lg border border-slate-300 text-sm font-medium text-slate-700 hover:bg-slate-50">Edit</a>
    <form method="POST" action="{{ route('equipments.destroy', $equipment) }}" onsubmit="return confirm('Hapus alat ini beserta seluruh riwayatnya?')">
        @csrf
        @method('DELETE')
        <button type="submit" class="px-3.5 py-2 rounded-lg bg-rose-600 text-white text-sm font-medium hover:bg-rose-700">Hapus</button>
    </form>
@endsection

@section('content')
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
        <div class="lg:col-span-2 bg-white rounded-xl border border-slate-200 p-5">
            <h2 class="font-semibold text-slate-900 mb-4">Informasi Alat</h2>
            <dl class="grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-3 text-sm">
                <div><dt class="text-slate-500">Kode Alat</dt><dd class="font-mono font-medium text-slate-900">{{ $equipment->code }}</dd></div>
                <div><dt class="text-slate-500">Kategori</dt><dd class="font-medium text-slate-900">{{ $equipment->category->name }}</dd></div>
                <div><dt class="text-slate-500">Lokasi / Ruangan</dt><dd class="font-medium text-slate-900">{{ $equipment->location->name }}</dd></div>
                <div><dt class="text-slate-500">Merek / Model</dt><dd class="font-medium text-slate-900">{{ $equipment->brand ?? '-' }} {{ $equipment->model ?? '' }}</dd></div>
                <div><dt class="text-slate-500">Nomor Seri</dt><dd class="font-mono text-slate-900">{{ $equipment->serial_number ?? '-' }}</dd></div>
                <div><dt class="text-slate-500">Tanggal Pembelian</dt><dd class="text-slate-900">{{ $equipment->purchase_date?->format('d M Y') ?? '-' }}</dd></div>
                <div><dt class="text-slate-500">Harga Perolehan</dt><dd class="text-slate-900">{{ $equipment->purchase_price ? 'Rp ' . number_format($equipment->purchase_price, 0, ',', '.') : '-' }}</dd></div>
                <div><dt class="text-slate-500">Status</dt><dd class="font-medium text-slate-900">{{ $equipment->status_label }}</dd></div>
            </dl>
            @if($equipment->notes)
                <div class="mt-4 pt-4 border-t border-slate-100 text-sm text-slate-700">
                    <span class="font-medium text-slate-500 block mb-1">Catatan:</span>
                    {{ $equipment->notes }}
                </div>
            @endif
        </div>

        <div class="bg-white rounded-xl border border-slate-200 p-5 space-y-4">
            <h2 class="font-semibold text-slate-900">Status Monitoring</h2>
            <div>
                <div class="text-xs text-slate-500 mb-1">Kondisi Saat Ini</div>
                <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-semibold {{ $equipment->condition === 'baik' ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700' }}">
                    {{ $equipment->condition_label }}
                </span>
            </div>
            <div class="pt-3 border-t border-slate-100">
                <div class="text-xs text-slate-500">Kalibrasi Terakhir / Berikutnya</div>
                <div class="text-sm font-medium text-slate-900 mt-0.5">
                    {{ $equipment->last_calibration_date?->format('d M Y') ?? '-' }}
                    &rarr;
                    <span class="{{ $equipment->calibration_status === 'terlambat' ? 'text-rose-600' : ($equipment->calibration_status === 'segera' ? 'text-amber-600' : 'text-emerald-700') }}">
                        {{ $equipment->next_calibration_date?->format('d M Y') ?? 'Belum dijadwalkan' }}
                    </span>
                </div>
                <div class="text-xs text-slate-500 mt-0.5">Interval: {{ $equipment->calibration_interval_months }} bulan</div>
            </div>
            <div class="pt-3 border-t border-slate-100">
                <div class="text-xs text-slate-500">Perawatan Terakhir / Berikutnya</div>
                <div class="text-sm font-medium text-slate-900 mt-0.5">
                    {{ $equipment->last_maintenance_date?->format('d M Y') ?? '-' }}
                    &rarr;
                    <span class="{{ $equipment->maintenance_status === 'terlambat' ? 'text-rose-600' : ($equipment->maintenance_status === 'segera' ? 'text-amber-600' : 'text-emerald-700') }}">
                        {{ $equipment->next_maintenance_date?->format('d M Y') ?? 'Belum dijadwalkan' }}
                    </span>
                </div>
                <div class="text-xs text-slate-500 mt-0.5">Interval: {{ $equipment->maintenance_interval_months }} bulan</div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Riwayat Perawatan -->
        <div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-200">
                <h2 class="font-semibold text-slate-900">Riwayat Perawatan</h2>
            </div>
            <div class="divide-y divide-slate-100">
                @forelse($equipment->maintenances as $m)
                    <div class="px-5 py-3 text-sm">
                        <div class="flex items-center justify-between">
                            <span class="font-medium text-slate-900">{{ \App\Models\Maintenance::TYPES[$m->type] ?? $m->type }}</span>
                            <span class="text-xs text-slate-500">{{ $m->maintenance_date->format('d M Y') }}</span>
                        </div>
                        <p class="text-xs text-slate-600 mt-1">{{ $m->description }}</p>
                        <div class="text-xs text-slate-500 mt-1">Teknisi: {{ $m->technician ?? '-' }} · Kondisi akhir: {{ \App\Models\Equipment::CONDITIONS[$m->condition_after] ?? $m->condition_after }}</div>
                    </div>
                @empty
                    <div class="px-5 py-6 text-center text-sm text-slate-500">Belum ada riwayat perawatan.</div>
                @endforelse
            </div>
        </div>

        <!-- Riwayat Kalibrasi -->
        <div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-200">
                <h2 class="font-semibold text-slate-900">Riwayat Kalibrasi</h2>
            </div>
            <div class="divide-y divide-slate-100">
                @forelse($equipment->calibrations as $c)
                    <div class="px-5 py-3 text-sm">
                        <div class="flex items-center justify-between">
                            <span class="font-medium text-slate-900">{{ $c->certificate_number ?? 'Tanpa No. Sertifikat' }}</span>
                            <span class="inline-flex px-2 py-0.5 rounded-full text-xs font-medium {{ $c->result === 'lulus' ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700' }}">
                                {{ \App\Models\Calibration::RESULTS[$c->result] ?? $c->result }}
                            </span>
                        </div>
                        <div class="text-xs text-slate-600 mt-1">{{ $c->provider ?? '-' }} · {{ $c->calibration_date->format('d M Y') }}</div>
                        @if($c->due_date)
                            <div class="text-xs text-slate-500 mt-0.5">Berlaku s/d: {{ $c->due_date->format('d M Y') }}</div>
                        @endif
                    </div>
                @empty
                    <div class="px-5 py-6 text-center text-sm text-slate-500">Belum ada riwayat kalibrasi.</div>
                @endforelse
            </div>
        </div>
    </div>
@endsection
