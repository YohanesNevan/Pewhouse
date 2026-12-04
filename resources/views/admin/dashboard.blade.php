@extends('layouts.admin')

@section('title', 'Dashboard Admin — Pewhouse')
@section('header', 'Dashboard Ringkasan')

@section('content')
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
        <div class="bg-white p-6 rounded-2xl border border-stone-200">
            <p class="text-sm text-slate-500">Total Hewan</p>
            <p class="text-3xl font-bold text-slate-900 mt-1">{{ \App\Models\Animal::count() }}</p>
        </div>
        <div class="bg-white p-6 rounded-2xl border border-stone-200">
            <p class="text-sm text-slate-500">Hewan Tersedia</p>
            <p class="text-3xl font-bold text-emerald-600 mt-1">{{ \App\Models\Animal::where('status', 'available')->count() }}</p>
        </div>
        <div class="bg-white p-6 rounded-2xl border border-stone-200">
            <p class="text-sm text-slate-500">Total Kategori</p>
            <p class="text-3xl font-bold text-amber-600 mt-1">{{ \App\Models\Category::count() }}</p>
        </div>
    </div>
@endsection