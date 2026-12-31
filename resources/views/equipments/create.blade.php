@extends('layouts.app')

@section('title', 'Tambah Alat')
@section('header', 'Tambah Alat Laboratorium')

@section('content')
    <div class="bg-white rounded-xl border border-slate-200 p-6">
        <form method="POST" action="{{ route('equipments.store') }}" class="space-y-6">
            @csrf
            @include('equipments.form')
            <div class="flex items-center gap-3 pt-2 border-t border-slate-100">
                <button type="submit" class="px-4 py-2 rounded-lg bg-teal-600 text-white text-sm font-medium hover:bg-teal-700">Simpan Alat</button>
                <a href="{{ route('equipments.index') }}" class="px-4 py-2 rounded-lg border border-slate-300 text-sm text-slate-700 hover:bg-slate-50">Batal</a>
            </div>
        </form>
    </div>
@endsection
