@extends('layouts.app')
@section('content')
<div class="mx-auto max-w-3xl"><div class="mb-6"><h1 class="text-2xl font-bold">{{ $flock->exists ? 'Ubah' : 'Tambah' }} Kelompok Ternak</h1><p class="text-sm text-slate-500">Isi informasi kelompok dan kandang dengan lengkap.</p></div>
<form method="POST" action="{{ $flock->exists ? route('flocks.update', $flock) : route('flocks.store') }}" class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-slate-200 sm:p-6">@csrf @if($flock->exists) @method('PUT') @endif
<div class="grid gap-4 sm:grid-cols-2">
@php $input='w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none'; @endphp
<div><label class="mb-1 block text-sm font-medium">Kode Kelompok *</label><input name="code" value="{{ old('code',$flock->code) }}" required class="{{ $input }}"></div>
<div><label class="mb-1 block text-sm font-medium">Nama Kelompok *</label><input name="name" value="{{ old('name',$flock->name) }}" required class="{{ $input }}"></div>
<div><label class="mb-1 block text-sm font-medium">Jenis Ayam *</label><select name="chicken_type" required class="{{ $input }}"><option value="">Pilih jenis</option>@foreach(['Broiler','Layer','Ayam Kampung'] as $type)<option @selected(old('chicken_type',$flock->chicken_type)===$type)>{{ $type }}</option>@endforeach</select></div>
<div><label class="mb-1 block text-sm font-medium">Jumlah Ayam *</label><input type="number" min="1" name="quantity" value="{{ old('quantity',$flock->quantity) }}" required class="{{ $input }}"></div>
<div><label class="mb-1 block text-sm font-medium">Tanggal Menetas/Mulai *</label><input type="date" max="{{ now()->format('Y-m-d') }}" name="started_at" value="{{ old('started_at',$flock->started_at?->format('Y-m-d')) }}" required class="{{ $input }}"></div>
<div><label class="mb-1 block text-sm font-medium">Kandang *</label><input name="coop" value="{{ old('coop',$flock->coop) }}" required class="{{ $input }}"></div>
<div><label class="mb-1 block text-sm font-medium">Status *</label><select name="status" class="{{ $input }}">@foreach(['aktif'=>'Aktif','selesai'=>'Selesai'] as $value=>$label)<option value="{{ $value }}" @selected(old('status',$flock->status ?: 'aktif')===$value)>{{ $label }}</option>@endforeach</select></div>
<div class="sm:col-span-2"><label class="mb-1 block text-sm font-medium">Catatan</label><textarea name="notes" rows="3" class="{{ $input }}">{{ old('notes',$flock->notes) }}</textarea></div></div>
<div class="mt-6 flex justify-end gap-3"><a href="{{ route('flocks.index') }}" class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-medium">Batal</a><button class="rounded-lg bg-emerald-600 px-4 py-2 text-sm font-semibold text-white">Simpan</button></div></form></div>
@endsection
