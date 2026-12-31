@extends('layouts.app')

@section('title', 'Dashboard')
@section('header', 'Dashboard Monitoring Alat Laboratorium')

@section('header_actions')
    <a href="{{ route('equipments.create') }}"
       class="inline-flex items-center px-3.5 py-2 rounded-lg bg-teal-600 text-white text-sm font-medium hover:bg-teal-700 transition">
        + Tambah Alat
    </a>
@endsection

@section('content')
    <!-- Stat Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <div class="bg-white rounded-xl border border-slate-200 p-5">
            <div class="text-xs font-medium text-slate-500 uppercase tracking-wide">Total Alat</div>
            <div class="mt-2 text-3xl font-bold text-slate-900">{{ $stats['total_equipment'] }}</div>
            <div class="mt-1 text-xs text-slate-500">{{ $stats['total_categories'] }} kategori · {{ $stats['total_locations'] }} ruangan</div>
        </div>
        <div class="bg-white rounded-xl border border-slate-200 p-5">
            <div class="text-xs font-medium text-emerald-600 uppercase tracking-wide">Kondisi Baik</div>
            <div class="mt-2 text-3xl font-bold text-emerald-700">{{ $stats['condition_good'] }}</div>
            <div class="mt-1 text-xs text-slate-500">Siap digunakan</div>
        </div>
        <div class="bg-white rounded-xl border border-slate-200 p-5">
            <div class="text-xs font-medium text-amber-600 uppercase tracking-wide">Perlu Perhatian</div>
            <div class="mt-2 text-3xl font-bold text-amber-700">{{ $stats['need_attention'] }}</div>
            <div class="mt-1 text-xs text-slate-500">Rusak / dalam perbaikan</div>
        </div>
        <div class="bg-white rounded-xl border border-slate-200 p-5">
            <div class="text-xs font-medium text-rose-600 uppercase tracking-wide">Kalibrasi Terlambat</div>
            <div class="mt-2 text-3xl font-bold text-rose-700">{{ $stats['calibration_overdue'] }}</div>
            <div class="mt-1 text-xs text-slate-500">{{ $stats['calibration_soon'] }} jatuh tempo &le; 30 hari</div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
        <!-- Due Calibrations -->
        <div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-200 flex items-center justify-between">
                <h2 class="font-semibold text-slate-900">Jadwal Kalibrasi (Terlambat &amp; &le;30 Hari)</h2>
                <a href="{{ route('calibrations.index') }}" class="text-xs font-medium text-teal-600 hover:underline">Lihat semua</a>
            </div>
            <div class="divide-y divide-slate-100">
                @forelse($dueCalibrations as $eq)
                    <div class="px-5 py-3 flex items-center justify-between gap-3">
                        <div class="min-w-0">
                            <a href="{{ route('equipments.show', $eq) }}" class="text-sm font-medium text-slate-900 hover:text-teal-600 truncate block">
                                {{ $eq->name }}
                            </a>
                            <div class="text-xs text-slate-500">{{ $eq->code }} · {{ $eq->location->name }}</div>
                        </div>
                        <div class="text-right flex-shrink-0">
                            <span class="inline-flex px-2 py-0.5 rounded-full text-xs font-medium {{ $eq->calibration_status === 'terlambat' ? 'bg-rose-100 text-rose-700' : 'bg-amber-100 text-amber-700' }}">
                                {{ $eq->next_calibration_date->format('d M Y') }}
                            </span>
                        </div>
                    </div>
                @empty
                    <div class="px-5 py-8 text-center text-sm text-slate-500">Semua jadwal kalibrasi masih aman.</div>
                @endforelse
            </div>
        </div>

        <!-- Due Maintenances -->
        <div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-200 flex items-center justify-between">
                <h2 class="font-semibold text-slate-900">Jadwal Perawatan (Terlambat &amp; &le;30 Hari)</h2>
                <a href="{{ route('maintenances.index') }}" class="text-xs font-medium text-teal-600 hover:underline">Lihat semua</a>
            </div>
            <div class="divide-y divide-slate-100">
                @forelse($dueMaintenances as $eq)
                    <div class="px-5 py-3 flex items-center justify-between gap-3">
                        <div class="min-w-0">
                            <a href="{{ route('equipments.show', $eq) }}" class="text-sm font-medium text-slate-900 hover:text-teal-600 truncate block">
                                {{ $eq->name }}
                            </a>
                            <div class="text-xs text-slate-500">{{ $eq->code }} · {{ $eq->location->name }}</div>
                        </div>
                        <div class="text-right flex-shrink-0">
                            <span class="inline-flex px-2 py-0.5 rounded-full text-xs font-medium {{ $eq->maintenance_status === 'terlambat' ? 'bg-rose-100 text-rose-700' : 'bg-amber-100 text-amber-700' }}">
                                {{ $eq->next_maintenance_date->format('d M Y') }}
                            </span>
                        </div>
                    </div>
                @empty
                    <div class="px-5 py-8 text-center text-sm text-slate-500">Semua jadwal perawatan masih aman.</div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Recent Activity -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-200">
                <h2 class="font-semibold text-slate-900">Perawatan Terbaru</h2>
            </div>
            <div class="divide-y divide-slate-100">
                @forelse($recentMaintenances as $m)
                    <div class="px-5 py-3">
                        <div class="flex items-center justify-between">
                            <a href="{{ route('equipments.show', $m->equipment) }}" class="text-sm font-medium text-slate-900 hover:text-teal-600">
                                {{ $m->equipment->name }}
                            </a>
                            <span class="text-xs text-slate-500">{{ $m->maintenance_date->format('d M Y') }}</span>
                        </div>
                        <div class="text-xs text-slate-600 mt-0.5">{{ \Illuminate\Support\Str::limit($m->description, 80) }}</div>
                    </div>
                @empty
                    <div class="px-5 py-6 text-center text-sm text-slate-500">Belum ada riwayat perawatan.</div>
                @endforelse
            </div>
        </div>

        <div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-200">
                <h2 class="font-semibold text-slate-900">Kalibrasi Terbaru</h2>
            </div>
            <div class="divide-y divide-slate-100">
                @forelse($recentCalibrations as $c)
                    <div class="px-5 py-3 flex items-center justify-between gap-3">
                        <div>
                            <a href="{{ route('equipments.show', $c->equipment) }}" class="text-sm font-medium text-slate-900 hover:text-teal-600">
                                {{ $c->equipment->name }}
                            </a>
                            <div class="text-xs text-slate-500">{{ $c->provider ?? '-' }} · {{ $c->certificate_number ?? 'Tanpa No. Sertifikat' }}</div>
                        </div>
                        <span class="inline-flex px-2 py-0.5 rounded-full text-xs font-medium {{ $c->result === 'lulus' ? 'bg-emerald-100 text-emerald-700' : ($c->result === 'lulus_bersyarat' ? 'bg-amber-100 text-amber-700' : 'bg-rose-100 text-rose-700') }}">
                            {{ \App\Models\Calibration::RESULTS[$c->result] ?? $c->result }}
                        </span>
                    </div>
                @empty
                    <div class="px-5 py-6 text-center text-sm text-slate-500">Belum ada riwayat kalibrasi.</div>
                @endforelse
            </div>
        </div>
    </div>
@endsection
