@extends('layouts.app')
@section('content')
<div class="mx-auto max-w-3xl"><div class="mb-6"><h1 class="text-2xl font-bold">{{ $schedule->exists ? 'Ubah' : 'Tambah' }} Jadwal Pakan</h1></div>
<form method="POST" action="{{ $schedule->exists ? route('feed.update',$schedule) : route('feed.store') }}" class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-slate-200">@csrf @if($schedule->exists) @method('PUT') @endif
@php $input='w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none'; @endphp
<div class="grid gap-4 sm:grid-cols-2">
<div><label class="mb-1 block text-sm font-medium">Kelompok *</label><select name="flock_id" required class="{{ $input }}"><option value="">Pilih kelompok</option>@foreach($flocks as $flock)<option value="{{ $flock->id }}" @selected(old('flock_id',$schedule->flock_id)==$flock->id)>{{ $flock->name }} ({{ $flock->code }})</option>@endforeach</select></div>
<div><label class="mb-1 block text-sm font-medium">Status *</label><select name="status" class="{{ $input }}">@foreach(['terjadwal','selesai','terlewat'] as $v)<option value="{{ $v }}" @selected(old('status',$schedule->status ?: 'terjadwal')===$v)>{{ ucfirst($v) }}</option>@endforeach</select></div>
<div><label class="mb-1 block text-sm font-medium">Tanggal *</label><input type="date" name="feed_date" value="{{ old('feed_date',$schedule->feed_date?->format('Y-m-d') ?: now()->format('Y-m-d')) }}" required class="{{ $input }}"></div>
<div><label class="mb-1 block text-sm font-medium">Waktu *</label><input type="time" name="feed_time" value="{{ old('feed_time',substr($schedule->feed_time ?? '07:00',0,5)) }}" required class="{{ $input }}"></div>
<div><label class="mb-1 block text-sm font-medium">Jenis Pakan *</label><input name="feed_type" value="{{ old('feed_type',$schedule->feed_type) }}" required class="{{ $input }}"></div>
<div class="grid grid-cols-2 gap-3"><div><label class="mb-1 block text-sm font-medium">Jumlah *</label><input type="number" step="0.01" min="0.01" name="quantity" value="{{ old('quantity',$schedule->quantity) }}" required class="{{ $input }}"></div><div><label class="mb-1 block text-sm font-medium">Satuan *</label><input name="unit" value="{{ old('unit',$schedule->unit ?: 'kg') }}" required class="{{ $input }}"></div></div>
<div class="sm:col-span-2"><label class="mb-1 block text-sm font-medium">Catatan</label><textarea name="notes" rows="3" class="{{ $input }}">{{ old('notes',$schedule->notes) }}</textarea></div></div>
<div class="mt-6 flex justify-end gap-3"><a href="{{ route('feed.index') }}" class="rounded-lg border px-4 py-2 text-sm">Batal</a><button class="rounded-lg bg-emerald-600 px-4 py-2 text-sm font-semibold text-white">Simpan</button></div></form></div>
@endsection
