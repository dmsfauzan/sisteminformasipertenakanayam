@extends('layouts.app')
@section('content')
<div class="mx-auto max-w-3xl"><div class="mb-6"><h1 class="text-2xl font-bold">{{ $schedule->exists ? 'Ubah' : 'Tambah' }} Jadwal Imunisasi</h1></div>
<form method="POST" action="{{ $schedule->exists ? route('vaccinations.update',$schedule) : route('vaccinations.store') }}" class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-slate-200">@csrf @if($schedule->exists) @method('PUT') @endif
@php $input='w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none'; @endphp
<div class="grid gap-4 sm:grid-cols-2">
<div><label class="mb-1 block text-sm font-medium">Kelompok *</label><select name="flock_id" required class="{{ $input }}"><option value="">Pilih kelompok</option>@foreach($flocks as $flock)<option value="{{ $flock->id }}" @selected(old('flock_id',$schedule->flock_id)==$flock->id)>{{ $flock->name }} ({{ $flock->code }})</option>@endforeach</select></div>
<div><label class="mb-1 block text-sm font-medium">Nama Vaksin *</label><input name="vaccine_name" value="{{ old('vaccine_name',$schedule->vaccine_name) }}" required class="{{ $input }}"></div>
<div><label class="mb-1 block text-sm font-medium">Tanggal Imunisasi *</label><input type="date" name="scheduled_date" value="{{ old('scheduled_date',$schedule->scheduled_date?->format('Y-m-d') ?: now()->format('Y-m-d')) }}" required class="{{ $input }}"></div>
<div><label class="mb-1 block text-sm font-medium">Metode</label><input name="method" value="{{ old('method',$schedule->method) }}" placeholder="Contoh: Tetes mata" class="{{ $input }}"></div>
<div><label class="mb-1 block text-sm font-medium">Status *</label><select name="status" class="{{ $input }}">@foreach(['terjadwal','selesai','terlewat','dibatalkan'] as $v)<option value="{{ $v }}" @selected(old('status',$schedule->status ?: 'terjadwal')===$v)>{{ ucfirst($v) }}</option>@endforeach</select></div>
<div><label class="mb-1 block text-sm font-medium">Tanggal Berikutnya</label><input type="date" name="next_date" value="{{ old('next_date',$schedule->next_date?->format('Y-m-d')) }}" class="{{ $input }}"></div>
<div class="sm:col-span-2"><label class="mb-1 block text-sm font-medium">Catatan</label><textarea name="notes" rows="3" class="{{ $input }}">{{ old('notes',$schedule->notes) }}</textarea></div></div>
<div class="mt-6 flex justify-end gap-3"><a href="{{ route('vaccinations.index') }}" class="rounded-lg border px-4 py-2 text-sm">Batal</a><button class="rounded-lg bg-emerald-600 px-4 py-2 text-sm font-semibold text-white">Simpan</button></div></form></div>
@endsection
