@extends('layouts.app')

@section('title', 'Perawatan')
@section('header', 'Monitoring & Log Perawatan Alat')

@section('content')
    <div class="bg-white rounded-xl border border-slate-200 p-5 mb-6">
        <h2 class="font-semibold text-slate-900 mb-4">Catat Perawatan Baru</h2>
        <form method="POST" action="{{ route('maintenances.store') }}" class="grid grid-cols-1 md:grid-cols-3 gap-4">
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
                <label class="block text-xs font-medium text-slate-700 mb-1">Tanggal Perawatan *</label>
                <input type="date" name="maintenance_date" value="{{ date('Y-m-d') }}" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-700 mb-1">Jenis Perawatan *</label>
                <select name="type" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    @foreach(\App\Models\Maintenance::TYPES as $val => $label)
                        <option value="{{ $val }}">{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-700 mb-1">Teknisi</label>
                <input type="text" name="technician" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm" placeholder="Nama teknisi">
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-700 mb-1">Kondisi Setelah Perawatan *</label>
                <select name="condition_after" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    @foreach(\App\Models\Equipment::CONDITIONS as $val => $label)
                        <option value="{{ $val }}">{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-700 mb-1">Status *</label>
                <select name="status" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    @foreach(\App\Models\Maintenance::STATUSES as $val => $label)
                        <option value="{{ $val }}">{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="md:col-span-2">
                <label class="block text-xs font-medium text-slate-700 mb-1">Deskripsi Pekerjaan *</label>
                <input type="text" name="description" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm" placeholder="Pembersihan, penggantian komponen, dll.">
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-700 mb-1">Biaya (Rp)</label>
                <input type="number" step="0.01" name="cost" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div class="md:col-span-3">
                <button type="submit" class="px-4 py-2 rounded-lg bg-teal-600 text-white text-sm font-medium hover:bg-teal-700">Simpan Log Perawatan</button>
            </div>
        </form>
    </div>

    <div class="bg-white rounded-xl border border-slate-200 overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-200 text-sm">
            <thead class="bg-slate-50 text-left text-xs font-semibold text-slate-500 uppercase tracking-wide">
                <tr>
                    <th class="px-4 py-3">Tanggal</th>
                    <th class="px-4 py-3">Alat</th>
                    <th class="px-4 py-3">Jenis</th>
                    <th class="px-4 py-3">Deskripsi</th>
                    <th class="px-4 py-3">Teknisi</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($maintenances as $m)
                    <tr>
                        <td class="px-4 py-3 whitespace-nowrap">{{ $m->maintenance_date->format('d M Y') }}</td>
                        <td class="px-4 py-3 font-medium"><a href="{{ route('equipments.show', $m->equipment) }}" class="hover:text-teal-600">{{ $m->equipment->name }}</a></td>
                        <td class="px-4 py-3">{{ \App\Models\Maintenance::TYPES[$m->type] ?? $m->type }}</td>
                        <td class="px-4 py-3 text-slate-600 max-w-xs truncate">{{ $m->description }}</td>
                        <td class="px-4 py-3">{{ $m->technician ?? '-' }}</td>
                        <td class="px-4 py-3">
                            <span class="inline-flex px-2 py-0.5 rounded-full text-xs font-medium {{ $m->status === 'selesai' ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700' }}">
                                {{ \App\Models\Maintenance::STATUSES[$m->status] ?? $m->status }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-right">
                            <form method="POST" action="{{ route('maintenances.destroy', $m) }}" onsubmit="return confirm('Hapus log perawatan ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-xs text-rose-600 hover:underline">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="px-4 py-8 text-center text-slate-500">Belum ada data perawatan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $maintenances->links() }}</div>
@endsection
