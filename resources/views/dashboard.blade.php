@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold text-slate-900">Dashboard</h1>
    <p class="text-sm text-slate-500">Ringkasan kondisi peternakan per {{ now()->translatedFormat('d F Y') }}.</p>
</div>

<div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
    <div class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-slate-200">
        <p class="text-sm text-slate-500">Total Populasi</p>
        <p class="mt-1 text-3xl font-bold text-emerald-700">{{ number_format($population, 0, ',', '.') }}</p>
        <p class="mt-1 text-xs text-slate-400">ayam dari kelompok aktif</p>
    </div>
    <div class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-slate-200">
        <p class="text-sm text-slate-500">Kelompok Aktif</p>
        <p class="mt-1 text-3xl font-bold text-slate-900">{{ $activeFlocks }}</p>
        <p class="mt-1 text-xs text-slate-400">kandang/kelompok berjalan</p>
    </div>
    <div class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-slate-200">
        <p class="text-sm text-slate-500">Pakan Hari Ini</p>
        <p class="mt-1 text-3xl font-bold text-amber-600">{{ $todayDone }} / {{ $todayTotal }}</p>
        <p class="mt-1 text-xs text-slate-400">{{ $todayTotal - $todayDone }} jadwal belum selesai</p>
    </div>
    <div class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-slate-200">
        <p class="text-sm text-slate-500">Imunisasi Mendatang</p>
        <p class="mt-1 text-3xl font-bold text-sky-700">{{ $vaccinations->count() }}</p>
        <p class="mt-1 text-xs text-slate-400">dalam 7 hari atau terlambat</p>
    </div>
</div>

<div class="mt-6 grid gap-6 lg:grid-cols-2">
    <section class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-slate-200">
        <div class="mb-4 flex items-center justify-between">
            <h2 class="font-semibold text-slate-900">Jadwal Imunisasi Terdekat</h2>
            <a href="{{ route('vaccinations.index') }}" class="text-sm font-medium text-emerald-700 hover:underline">Lihat semua</a>
        </div>
        @forelse ($vaccinations as $schedule)
            <div class="flex items-start justify-between border-b border-slate-100 py-3 last:border-0">
                <div>
                    <p class="text-sm font-medium">{{ $schedule->vaccine_name }}</p>
                    <p class="text-xs text-slate-500">{{ $schedule->flock->name }} · {{ $schedule->scheduled_date->format('d-m-Y') }}</p>
                </div>
                <span class="rounded-full px-2 py-0.5 text-xs font-medium {{ $schedule->scheduled_date->isBefore(today()) ? 'bg-red-100 text-red-700' : 'bg-sky-100 text-sky-700' }}">
                    {{ $schedule->scheduled_date->isBefore(today()) ? 'Terlambat' : 'Terjadwal' }}
                </span>
            </div>
        @empty
            <p class="py-8 text-center text-sm text-slate-400">Tidak ada jadwal imunisasi dalam 7 hari ke depan.</p>
        @endforelse
    </section>

    <section class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-slate-200">
        <div class="mb-4 flex items-center justify-between">
            <h2 class="font-semibold text-slate-900">Kelompok Ternak</h2>
            <a href="{{ route('flocks.index') }}" class="text-sm font-medium text-emerald-700 hover:underline">Kelola</a>
        </div>
        @forelse ($flocks as $flock)
            <div class="flex items-center justify-between border-b border-slate-100 py-3 last:border-0">
                <div>
                    <p class="text-sm font-medium">{{ $flock->name }} <span class="text-xs text-slate-400">({{ $flock->code }})</span></p>
                    <p class="text-xs text-slate-500">{{ $flock->chicken_type }} · {{ number_format($flock->quantity, 0, ',', '.') }} ekor</p>
                </div>
                <span class="text-xs font-medium text-emerald-700">{{ $flock->age }} hari</span>
            </div>
        @empty
            <p class="py-8 text-center text-sm text-slate-400">Belum ada kelompok ternak aktif.</p>
        @endforelse
    </section>
</div>

<section class="mt-6 rounded-2xl bg-white p-5 shadow-sm ring-1 ring-slate-200">
    <h2 class="mb-4 font-semibold text-slate-900">Aktivitas Terbaru</h2>
    @forelse ($activities as $activity)
        <div class="flex items-center justify-between border-b border-slate-100 py-3 text-sm last:border-0">
            <span>{{ $activity['label'] }}</span>
            <span class="text-xs text-slate-400">{{ $activity['date']->diffForHumans() }}</span>
        </div>
    @empty
        <p class="py-6 text-center text-sm text-slate-400">Belum ada aktivitas.</p>
    @endforelse
</section>
@endsection
