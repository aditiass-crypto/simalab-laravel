@extends('layouts.app')

@section('title', 'Edit Alat')
@section('header', 'Edit Alat: ' . $equipment->name)

@section('content')
    <div class="bg-white rounded-xl border border-slate-200 p-6">
        <form method="POST" action="{{ route('equipments.update', $equipment) }}" class="space-y-6">
            @csrf
            @method('PUT')
            @include('equipments.form')
            <div class="flex items-center gap-3 pt-2 border-t border-slate-100">
                <button type="submit" class="px-4 py-2 rounded-lg bg-teal-600 text-white text-sm font-medium hover:bg-teal-700">Perbarui Alat</button>
                <a href="{{ route('equipments.show', $equipment) }}" class="px-4 py-2 rounded-lg border border-slate-300 text-sm text-slate-700 hover:bg-slate-50">Batal</a>
            </div>
        </form>
    </div>
@endsection
