@extends('layouts.app')
@section('content')
<div class="mb-6 flex flex-col justify-between gap-3 sm:flex-row sm:items-center print:hidden"><div><h1 class="text-2xl font-bold">Laporan</h1><p class="text-sm text-slate-500">Rekap data ternak, pakan, dan imunisasi.</p></div><div class="flex gap-2"><a href="{{ route('reports.index', request()->query() + ['csv' => 1]) }}" class="rounded-lg border border-emerald-600 px-4 py-2 text-sm font-semibold text-emerald-700">Ekspor CSV</a><button onclick="window.print()" class="rounded-lg bg-emerald-600 px-4 py-2 text-sm font-semibold text-white">Cetak</button></div></div>

<div class="mb-6 hidden print:block">
    <h1 class="text-xl font-bold">Laporan Peternakan Ayam</h1>
    <p class="text-sm">Dicetak: {{ now()->format('d-m-Y H:i') }}</p>
    <p class="text-sm">
        Periode:
        {{ request('from') ? \Illuminate\Support\Carbon::parse(request('from'))->format('d-m-Y') : 'Semua' }}
        &ndash;
        {{ request('to') ? \Illuminate\Support\Carbon::parse(request('to'))->format('d-m-Y') : 'Semua' }}
        @if(request('chicken_type')) &middot; Jenis: {{ request('chicken_type') }} @endif
        @if(request('status')) &middot; Status kelompok: {{ ucfirst(request('status')) }} @endif
        @if(request('flock_id')) &middot; Kelompok: {{ $flockOptions->firstWhere('id', request('flock_id'))?->name ?? '-' }} @endif
        @if(request('feed_status')) &middot; Status pakan: {{ ucfirst(request('feed_status')) }} @endif
        @if(request('vaccination_status')) &middot; Status imunisasi: {{ ucfirst(request('vaccination_status')) }} @endif
    </p>
</div>

<form class="mb-6 grid gap-3 rounded-2xl bg-white p-4 shadow-sm ring-1 ring-slate-200 sm:grid-cols-2 lg:grid-cols-4 print:hidden">
    <div><label class="mb-1 block text-xs font-medium text-slate-500">Dari tanggal</label><input type="date" name="from" value="{{ request('from') }}" class="w-full rounded-lg border px-3 py-2 text-sm"></div>
    <div><label class="mb-1 block text-xs font-medium text-slate-500">Sampai tanggal</label><input type="date" name="to" value="{{ request('to') }}" class="w-full rounded-lg border px-3 py-2 text-sm"></div>
    <div><label class="mb-1 block text-xs font-medium text-slate-500">Kelompok</label><select name="flock_id" class="w-full rounded-lg border px-3 py-2 text-sm"><option value="">Semua kelompok</option>@foreach($flockOptions as $f)<option value="{{ $f->id }}" @selected(request('flock_id')==$f->id)>{{ $f->name }}</option>@endforeach</select></div>
    <div><label class="mb-1 block text-xs font-medium text-slate-500">Jenis ayam</label><select name="chicken_type" class="w-full rounded-lg border px-3 py-2 text-sm"><option value="">Semua jenis</option>@foreach(['Broiler','Layer','Ayam Kampung'] as $type)<option value="{{ $type }}" @selected(request('chicken_type')===$type)>{{ $type }}</option>@endforeach</select></div>
    <div><label class="mb-1 block text-xs font-medium text-slate-500">Status kelompok</label><select name="status" class="w-full rounded-lg border px-3 py-2 text-sm"><option value="">Semua status</option>@foreach(['aktif','selesai'] as $s)<option value="{{ $s }}" @selected(request('status')===$s)>{{ ucfirst($s) }}</option>@endforeach</select></div>
    <div><label class="mb-1 block text-xs font-medium text-slate-500">Status pakan</label><select name="feed_status" class="w-full rounded-lg border px-3 py-2 text-sm"><option value="">Semua status</option>@foreach(['terjadwal','selesai','terlewat'] as $s)<option value="{{ $s }}" @selected(request('feed_status')===$s)>{{ ucfirst($s) }}</option>@endforeach</select></div>
    <div><label class="mb-1 block text-xs font-medium text-slate-500">Status imunisasi</label><select name="vaccination_status" class="w-full rounded-lg border px-3 py-2 text-sm"><option value="">Semua status</option>@foreach(['terjadwal','selesai','terlewat','dibatalkan'] as $s)<option value="{{ $s }}" @selected(request('vaccination_status')===$s)>{{ ucfirst($s) }}</option>@endforeach</select></div>
    <div class="flex items-end gap-2"><button class="flex-1 rounded-lg bg-slate-800 px-4 py-2 text-sm text-white">Terapkan</button><a href="{{ route('reports.index') }}" class="rounded-lg border px-3 py-2 text-sm">Reset</a></div>
</form>

<h2 class="mb-2 text-lg font-semibold">Data Kelompok Ternak</h2>
<div class="mb-8 overflow-x-auto rounded-2xl bg-white shadow-sm ring-1 ring-slate-200 print:rounded-none print:shadow-none print:ring-0"><table class="w-full text-left text-sm print:text-xs"><thead class="bg-slate-50 text-xs uppercase text-slate-500"><tr><th class="p-3">Kode</th><th class="p-3">Kelompok</th><th class="p-3">Jenis</th><th class="p-3">Populasi</th><th class="p-3">Umur</th><th class="p-3">Kandang</th><th class="p-3">Status</th></tr></thead><tbody class="divide-y">@forelse($flocks as $flock)<tr><td class="p-3">{{ $flock->code }}</td><td class="p-3">{{ $flock->name }}</td><td class="p-3">{{ $flock->chicken_type }}</td><td class="p-3">{{ number_format($flock->quantity,0,',','.') }} ekor</td><td class="p-3">{{ $flock->age }} hari</td><td class="p-3">{{ $flock->coop }}</td><td class="p-3">{{ ucfirst($flock->status) }}</td></tr>@empty<tr><td colspan="7" class="p-8 text-center text-slate-400">Tidak ada data.</td></tr>@endforelse</tbody></table></div>

<h2 class="mb-2 text-lg font-semibold">Rekap Pakan</h2>
<div class="mb-8 overflow-x-auto rounded-2xl bg-white shadow-sm ring-1 ring-slate-200 print:rounded-none print:shadow-none print:ring-0"><table class="w-full text-left text-sm print:text-xs"><thead class="bg-slate-50 text-xs uppercase text-slate-500"><tr><th class="p-3">Tanggal</th><th class="p-3">Kelompok</th><th class="p-3">Jenis</th><th class="p-3">Jumlah</th><th class="p-3">Realisasi</th><th class="p-3">Status</th></tr></thead><tbody class="divide-y">@forelse($feed as $item)<tr><td class="p-3">{{ $item->feed_date->format('d-m-Y') }}</td><td class="p-3">{{ $item->flock->name }}</td><td class="p-3">{{ $item->feed_type }}</td><td class="p-3">{{ $item->quantity }} {{ $item->unit }}</td><td class="p-3">{{ $item->completed_at?->format('d-m-Y H:i') ?? '-' }}</td><td class="p-3">{{ ucfirst($item->status) }}</td></tr>@empty<tr><td colspan="6" class="p-8 text-center text-slate-400">Tidak ada data.</td></tr>@endforelse</tbody></table></div>

<h2 class="mb-2 text-lg font-semibold">Rekap Imunisasi</h2>
<div class="mb-8 overflow-x-auto rounded-2xl bg-white shadow-sm ring-1 ring-slate-200 print:rounded-none print:shadow-none print:ring-0"><table class="w-full text-left text-sm print:text-xs"><thead class="bg-slate-50 text-xs uppercase text-slate-500"><tr><th class="p-3">Tanggal</th><th class="p-3">Kelompok</th><th class="p-3">Vaksin</th><th class="p-3">Metode</th><th class="p-3">Realisasi</th><th class="p-3">Status</th></tr></thead><tbody class="divide-y">@forelse($vaccinations as $item)<tr><td class="p-3">{{ $item->scheduled_date->format('d-m-Y') }}</td><td class="p-3">{{ $item->flock->name }}</td><td class="p-3">{{ $item->vaccine_name }}</td><td class="p-3">{{ $item->method ?? '-' }}</td><td class="p-3">{{ $item->completed_at?->format('d-m-Y H:i') ?? '-' }}</td><td class="p-3">{{ ucfirst($item->status) }}</td></tr>@empty<tr><td colspan="6" class="p-8 text-center text-slate-400">Tidak ada data.</td></tr>@endforelse</tbody></table></div>
@endsection
