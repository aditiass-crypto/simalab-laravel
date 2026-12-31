@extends('layouts.app')

@section('title', 'Data Master')
@section('header', 'Data Master Kategori & Lokasi Lab')

@section('content')
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Categories -->
        <div class="bg-white rounded-xl border border-slate-200 p-5">
            <h2 class="font-semibold text-slate-900 mb-4">Kategori Alat</h2>
            <form method="POST" action="{{ route('master.categories.store') }}" class="flex flex-col sm:flex-row gap-2 mb-4">
                @csrf
                <input type="text" name="code" required placeholder="Kode" class="sm:w-24 rounded-lg border border-slate-300 px-3 py-2 text-sm">
                <input type="text" name="name" required placeholder="Nama kategori" class="flex-1 rounded-lg border border-slate-300 px-3 py-2 text-sm">
                <button type="submit" class="px-4 py-2 rounded-lg bg-teal-600 text-white text-sm font-medium hover:bg-teal-700">Tambah</button>
            </form>
            <div class="divide-y divide-slate-100">
                @foreach($categories as $cat)
                    <div class="py-2.5 flex items-center justify-between text-sm">
                        <div>
                            <span class="font-mono text-xs text-slate-500 mr-2">{{ $cat->code }}</span>
                            <span class="font-medium text-slate-900">{{ $cat->name }}</span>
                            <span class="text-xs text-slate-400 ml-2">({{ $cat->equipments_count }} alat)</span>
                        </div>
                        <form method="POST" action="{{ route('master.categories.destroy', $cat) }}">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-xs text-rose-600 hover:underline">Hapus</button>
                        </form>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Locations -->
        <div class="bg-white rounded-xl border border-slate-200 p-5">
            <h2 class="font-semibold text-slate-900 mb-4">Lokasi / Ruangan Lab</h2>
            <form method="POST" action="{{ route('master.locations.store') }}" class="grid grid-cols-1 sm:grid-cols-3 gap-2 mb-4">
                @csrf
                <input type="text" name="name" required placeholder="Nama ruangan" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
                <input type="text" name="building" placeholder="Gedung / Lt." class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
                <button type="submit" class="px-4 py-2 rounded-lg bg-teal-600 text-white text-sm font-medium hover:bg-teal-700">Tambah</button>
            </form>
            <div class="divide-y divide-slate-100">
                @foreach($locations as $loc)
                    <div class="py-2.5 flex items-center justify-between text-sm">
                        <div>
                            <span class="font-medium text-slate-900">{{ $loc->name }}</span>
                            @if($loc->building)
                                <span class="text-xs text-slate-500 ml-1">· {{ $loc->building }}</span>
                            @endif
                            <span class="text-xs text-slate-400 ml-2">({{ $loc->equipments_count }} alat)</span>
                        </div>
                        <form method="POST" action="{{ route('master.locations.destroy', $loc) }}">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-xs text-rose-600 hover:underline">Hapus</button>
                        </form>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
@endsection
