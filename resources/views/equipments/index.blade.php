@extends('layouts.app')

@section('title', 'Inventaris Alat')
@section('header', 'Inventaris Alat Laboratorium')

@section('header_actions')
    <a href="{{ route('equipments.create') }}"
       class="inline-flex items-center px-3.5 py-2 rounded-lg bg-teal-600 text-white text-sm font-medium hover:bg-teal-700 transition">
        + Tambah Alat
    </a>
@endsection

@section('content')
    <form method="GET" action="{{ route('equipments.index') }}" class="bg-white rounded-xl border border-slate-200 p-4 mb-5 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari kode, nama, merek..."
               class="rounded-lg border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-teal-500">
        <select name="category_id" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
            <option value="">Semua Kategori</option>
            @foreach($categories as $cat)
                <option value="{{ $cat->id }}" @selected(request('category_id') == $cat->id)>{{ $cat->name }}</option>
            @endforeach
        </select>
        <select name="location_id" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
            <option value="">Semua Ruangan</option>
            @foreach($locations as $loc)
                <option value="{{ $loc->id }}" @selected(request('location_id') == $loc->id)>{{ $loc->name }}</option>
            @endforeach
        </select>
        <select name="condition" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
            <option value="">Semua Kondisi</option>
            @foreach(\App\Models\Equipment::CONDITIONS as $val => $label)
                <option value="{{ $val }}" @selected(request('condition') == $val)>{{ $label }}</option>
            @endforeach
        </select>
        <div class="flex gap-2">
            <button type="submit" class="flex-1 rounded-lg bg-slate-900 text-white px-3 py-2 text-sm font-medium hover:bg-slate-800">Filter</button>
            <a href="{{ route('equipments.index') }}" class="rounded-lg border border-slate-300 px-3 py-2 text-sm text-slate-700 hover:bg-slate-50">Reset</a>
        </div>
    </form>

    <div class="bg-white rounded-xl border border-slate-200 overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-200 text-sm">
            <thead class="bg-slate-50 text-left text-xs font-semibold text-slate-500 uppercase tracking-wide">
                <tr>
                    <th class="px-4 py-3">Kode</th>
                    <th class="px-4 py-3">Nama Alat</th>
                    <th class="px-4 py-3">Lokasi</th>
                    <th class="px-4 py-3">Kondisi</th>
                    <th class="px-4 py-3">Kalibrasi Berikutnya</th>
                    <th class="px-4 py-3">Perawatan Berikutnya</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($equipments as $eq)
                    @php
                        $condColor = match($eq->condition) {
                            'baik' => 'bg-emerald-100 text-emerald-700',
                            'rusak_ringan', 'dalam_perbaikan' => 'bg-amber-100 text-amber-700',
                            'rusak_berat' => 'bg-rose-100 text-rose-700',
                            default => 'bg-slate-100 text-slate-700',
                        };
                    @endphp
                    <tr class="hover:bg-slate-50">
                        <td class="px-4 py-3 font-mono text-xs text-slate-600 whitespace-nowrap">{{ $eq->code }}</td>
                        <td class="px-4 py-3">
                            <a href="{{ route('equipments.show', $eq) }}" class="font-medium text-slate-900 hover:text-teal-600">{{ $eq->name }}</a>
                            <div class="text-xs text-slate-500">{{ $eq->category->name }} · {{ $eq->brand ?? '-' }}</div>
                        </td>
                        <td class="px-4 py-3 text-slate-700">{{ $eq->location->name }}</td>
                        <td class="px-4 py-3 whitespace-nowrap">
                            <span class="inline-flex px-2 py-0.5 rounded-full text-xs font-medium {{ $condColor }}">
                                {{ $eq->condition_label }}
                            </span>
                        </td>
                        <td class="px-4 py-3 whitespace-nowrap">
                            @if($eq->next_calibration_date)
                                <span class="text-xs font-medium {{ $eq->calibration_status === 'terlambat' ? 'text-rose-600' : ($eq->calibration_status === 'segera' ? 'text-amber-600' : 'text-slate-700') }}">
                                    {{ $eq->next_calibration_date->format('d M Y') }}
                                </span>
                            @else
                                <span class="text-xs text-slate-400">-</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 whitespace-nowrap">
                            @if($eq->next_maintenance_date)
                                <span class="text-xs font-medium {{ $eq->maintenance_status === 'terlambat' ? 'text-rose-600' : ($eq->maintenance_status === 'segera' ? 'text-amber-600' : 'text-slate-700') }}">
                                    {{ $eq->next_maintenance_date->format('d M Y') }}
                                </span>
                            @else
                                <span class="text-xs text-slate-400">-</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-right whitespace-nowrap space-x-2">
                            <a href="{{ route('equipments.show', $eq) }}" class="text-teal-600 hover:underline text-xs font-medium">Detail</a>
                            <a href="{{ route('equipments.edit', $eq) }}" class="text-slate-600 hover:underline text-xs font-medium">Edit</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-4 py-8 text-center text-slate-500">Tidak ada data alat yang sesuai.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $equipments->links() }}
    </div>
@endsection
