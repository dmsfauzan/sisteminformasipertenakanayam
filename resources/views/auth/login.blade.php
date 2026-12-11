<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk - Sistem Informasi Peternakan Ayam</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="grid min-h-screen place-items-center bg-gradient-to-br from-emerald-950 via-emerald-900 to-emerald-700 p-4">
    <div class="w-full max-w-md rounded-2xl bg-white p-6 shadow-2xl sm:p-8">
        <div class="mb-6 text-center">
            <div class="mx-auto mb-3 grid h-14 w-14 place-items-center rounded-2xl bg-emerald-100 text-3xl">🐔</div>
            <h1 class="text-xl font-bold text-slate-900">Sistem Informasi Peternakan Ayam</h1>
            <p class="mt-1 text-sm text-slate-500">Masuk untuk mengelola ternak, pakan, dan imunisasi.</p>
        </div>
        @if ($errors->any())
            <div class="mb-4 rounded-xl bg-red-50 px-4 py-3 text-sm text-red-700">{{ $errors->first() }}</div>
        @endif
        <form method="POST" action="{{ route('login') }}" class="space-y-4">
            @csrf
            <div>
                <label for="email" class="mb-1 block text-sm font-medium">Email</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus class="w-full rounded-lg border border-slate-300 px-3 py-2 focus:border-emerald-500 focus:outline-none">
            </div>
            <div>
                <label for="password" class="mb-1 block text-sm font-medium">Password</label>
                <input id="password" name="password" type="password" required class="w-full rounded-lg border border-slate-300 px-3 py-2 focus:border-emerald-500 focus:outline-none">
            </div>
            <label class="flex items-center gap-2 text-sm text-slate-600">
                <input type="checkbox" name="remember" value="1" class="rounded border-slate-300"> Ingat saya
            </label>
            <button class="w-full rounded-lg bg-emerald-600 px-4 py-2.5 font-semibold text-white hover:bg-emerald-700">Masuk</button>
        </form>
        <p class="mt-6 text-center text-xs text-slate-400">Gunakan akun demo dari seeder untuk lingkungan lokal.</p>
    </div>
</body>
</html>
