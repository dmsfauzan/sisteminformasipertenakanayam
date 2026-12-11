@extends('layouts.app')
@section('content')
<div class="mx-auto max-w-2xl"><div class="mb-6"><h1 class="text-2xl font-bold">{{ $user->exists ? 'Ubah' : 'Tambah' }} Akun</h1><p class="text-sm text-slate-500">{{ $user->exists ? 'Kosongkan password jika tidak ingin mengubahnya.' : 'Password minimal 8 karakter.' }}</p></div>
<form method="POST" action="{{ $user->exists ? route('users.update',$user) : route('users.store') }}" class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-slate-200">@csrf @if($user->exists) @method('PUT') @endif
@php $input='w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none'; @endphp
<div class="space-y-4">
<div><label class="mb-1 block text-sm font-medium">Nama *</label><input name="name" value="{{ old('name',$user->name) }}" required class="{{ $input }}"></div>
<div><label class="mb-1 block text-sm font-medium">Email *</label><input type="email" name="email" value="{{ old('email',$user->email) }}" required class="{{ $input }}"></div>
<div class="grid gap-4 sm:grid-cols-2"><div><label class="mb-1 block text-sm font-medium">Peran *</label><select name="role" class="{{ $input }}"><option value="admin" @selected(old('role',$user->role ?: 'admin')==='admin')>Admin</option><option value="super_admin" @selected(old('role',$user->role)==='super_admin')>Super Admin</option></select></div><div><label class="mb-1 block text-sm font-medium">Status *</label><select name="is_active" class="{{ $input }}"><option value="1" @selected(old('is_active',$user->is_active ?? true))>Aktif</option><option value="0" @selected(old('is_active',$user->is_active ?? true)==false)>Nonaktif</option></select></div></div>
<div class="grid gap-4 sm:grid-cols-2"><div><label class="mb-1 block text-sm font-medium">Password {{ $user->exists ? '(opsional)' : '*' }}</label><input type="password" name="password" {{ $user->exists ? '' : 'required' }} class="{{ $input }}"></div><div><label class="mb-1 block text-sm font-medium">Konfirmasi Password</label><input type="password" name="password_confirmation" class="{{ $input }}"></div></div>
</div>
<div class="mt-6 flex justify-end gap-3"><a href="{{ route('users.index') }}" class="rounded-lg border px-4 py-2 text-sm">Batal</a><button class="rounded-lg bg-emerald-600 px-4 py-2 text-sm font-semibold text-white">Simpan</button></div></form></div>
@endsection
