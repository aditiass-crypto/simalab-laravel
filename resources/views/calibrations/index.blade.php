@extends('layouts.app')

@section('title', 'Kalibrasi')
@section('header', 'Monitoring & Log Kalibrasi Alat')

@section('content')
    <div class="bg-white rounded-xl border border-slate-200 p-5 mb-6">
        <h2 class="font-semibold text-slate-900 mb-4">Catat Kalibrasi Baru</h2>
        <form method="POST" action="{{ route('calibrations.store') }}" class="grid grid-cols-1 md:grid-cols-3 gap-4">
            @csrf
            <div>
                <label class="block text-xs font-medium text-slate-700 mb-1">Alat *</label>
                <select name="equipment_id" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    <option value="">-- Pilih Alat --</option>
                    @foreach($equipments as $eq)
                        <option value="{{ $eq->id }}">{{ $eq->code }} - {{ $eq->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-700 mb-1">Tanggal Kalibrasi *</label>
                <input type="date" name="calibration_date" value="{{ date('Y-m-d') }}" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-700 mb-1">Jatuh Tempo Berikutnya (opsional)</label>
                <input type="date" name="due_date" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-700 mb-1">No. Sertifikat</label>
                <input type="text" name="certificate_number" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm" placeholder="CERT-...">
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-700 mb-1">Lembaga / Vendor Kalibrasi</label>
                <input type="text" name="provider" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm" placeholder="Balai Kalibrasi / Internal">
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-700 mb-1">Hasil *</label>
                <select name="result" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    @foreach(\App\Models\Calibration::RESULTS as $val => $label)
                        <option value="{{ $val }}">{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="md:col-span-3">
                <button type="submit" class="px-4 py-2 rounded-lg bg-teal-600 text-white text-sm font-medium hover:bg-teal-700">Simpan Data Kalibrasi</button>
            </div>
        </form>
    </div>

    <div class="bg-white rounded-xl border border-slate-200 overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-200 text-sm">
            <thead class="bg-slate-50 text-left text-xs font-semibold text-slate-500 uppercase tracking-wide">
                <tr>
                    <th class="px-4 py-3">Tanggal</th>
                    <th class="px-4 py-3">Alat</th>
                    <th class="px-4 py-3">No. Sertifikat</th>
                    <th class="px-4 py-3">Lembaga</th>
                    <th class="px-4 py-3">Jatuh Tempo</th>
                    <th class="px-4 py-3">Hasil</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($calibrations as $c)
                    <tr>
                        <td class="px-4 py-3 whitespace-nowrap">{{ $c->calibration_date->format('d M Y') }}</td>
                        <td class="px-4 py-3 font-medium"><a href="{{ route('equipments.show', $c->equipment) }}" class="hover:text-teal-600">{{ $c->equipment->name }}</a></td>
                        <td class="px-4 py-3 font-mono text-xs">{{ $c->certificate_number ?? '-' }}</td>
                        <td class="px-4 py-3">{{ $c->provider ?? '-' }}</td>
                        <td class="px-4 py-3 whitespace-nowrap">{{ $c->due_date?->format('d M Y') ?? '-' }}</td>
                        <td class="px-4 py-3">
                            <span class="inline-flex px-2 py-0.5 rounded-full text-xs font-medium {{ $c->result === 'lulus' ? 'bg-emerald-100 text-emerald-700' : ($c->result === 'lulus_bersyarat' ? 'bg-amber-100 text-amber-700' : 'bg-rose-100 text-rose-700') }}">
                                {{ \App\Models\Calibration::RESULTS[$c->result] ?? $c->result }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-right">
                            <form method="POST" action="{{ route('calibrations.destroy', $c) }}" onsubmit="return confirm('Hapus data kalibrasi ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-xs text-rose-600 hover:underline">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="px-4 py-8 text-center text-slate-500">Belum ada data kalibrasi.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $calibrations->links() }}</div>
@endsection
