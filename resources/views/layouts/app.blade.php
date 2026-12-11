<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Sistem Informasi Peternakan Ayam' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-100 text-slate-800 antialiased">
<div class="min-h-screen md:flex">
    <aside id="sidebar" class="fixed inset-y-0 left-0 z-40 hidden w-64 flex-col bg-emerald-950 text-emerald-50 md:static md:flex print:hidden">
        <div class="flex items-center justify-between gap-3 px-5 py-5">
            <div class="flex items-center gap-3">
                <span class="grid h-10 w-10 place-items-center rounded-xl bg-emerald-500 text-xl font-bold text-white">🐔</span>
                <div>
                    <p class="font-semibold leading-tight">Peternakan Ayam</p>
                    <p class="text-xs text-emerald-300">Sistem Informasi</p>
                </div>
            </div>
            <button type="button" id="sidebarClose" class="rounded-lg p-1 text-lg text-emerald-200 hover:bg-emerald-900 md:hidden" aria-label="Tutup menu">✕</button>
        </div>
        <nav class="flex-1 space-y-1 px-3 py-4 text-sm">
            @php
                $menu = [
                    ['dashboard', 'Dashboard', '▦'],
                    ['flocks.index', 'Data Ternak', '🐔'],
                    ['feed.index', 'Jadwal Pakan', '🌾'],
                    ['vaccinations.index', 'Imunisasi', '💉'],
                    ['reports.index', 'Laporan', '📄'],
                ];
            @endphp
            @foreach ($menu as [$route, $label, $icon])
                <a href="{{ route($route) }}" class="flex items-center gap-3 rounded-lg px-3 py-2.5 transition {{ request()->routeIs($route) ? 'bg-emerald-600 text-white' : 'text-emerald-100 hover:bg-emerald-900' }}">
                    <span>{{ $icon }}</span><span>{{ $label }}</span>
                </a>
            @endforeach
            @if (auth()->user()->isSuperAdmin())
                <a href="{{ route('users.index') }}" class="flex items-center gap-3 rounded-lg px-3 py-2.5 transition {{ request()->routeIs('users.*') ? 'bg-emerald-600 text-white' : 'text-emerald-100 hover:bg-emerald-900' }}">
                    <span>👤</span><span>Pengguna</span>
                </a>
            @endif
        </nav>
        <div class="border-t border-emerald-900 p-4 text-xs">
            <p class="font-semibold">{{ auth()->user()->name }}</p>
            <p class="text-emerald-300">{{ auth()->user()->isSuperAdmin() ? 'Super Admin' : 'Admin' }}</p>
        </div>
    </aside>

    <div class="flex min-w-0 flex-1 flex-col">
        <header class="flex items-center justify-between border-b border-slate-200 bg-white px-4 py-3 md:px-6 print:hidden">
            <div class="flex items-center gap-3">
                <button type="button" id="sidebarToggle" class="rounded-lg border border-slate-200 px-2.5 py-1.5 text-lg md:hidden" aria-label="Buka menu">☰</button>
                <span class="text-sm font-medium text-slate-500">Sistem Informasi Peternakan Ayam</span>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="rounded-lg bg-slate-100 px-3 py-1.5 text-sm font-medium hover:bg-slate-200">Keluar</button>
            </form>
        </header>

        <main class="mx-auto w-full max-w-7xl flex-1 p-4 md:p-6 print:max-w-none print:p-0">
            @if (session('success'))
                <div class="mb-4 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800" role="status">{{ session('success') }}</div>
            @endif
            @if ($errors->any())
                <div class="mb-4 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800" role="alert">
                    <p class="font-semibold">Periksa kembali data berikut:</p>
                    <ul class="mt-1 list-inside list-disc">
                        @foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach
                    </ul>
                </div>
            @endif
            @yield('content')
        </main>
        <footer class="px-4 pb-4 text-center text-xs text-slate-400 print:hidden">Sistem Informasi Peternakan Ayam &copy; {{ date('Y') }}</footer>
    </div>
</div>
<script>
    document.getElementById('sidebarToggle')?.addEventListener('click', function () {
        document.getElementById('sidebar')?.classList.remove('hidden');
    });
    document.getElementById('sidebarClose')?.addEventListener('click', function () {
        document.getElementById('sidebar')?.classList.add('hidden');
    });
</script>
</body>
</html>
