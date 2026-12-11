<div class="flex items-center gap-2">
    <a href="{{ $editUrl }}" class="rounded-lg bg-slate-100 px-2.5 py-1.5 text-xs font-medium text-slate-700 hover:bg-slate-200">Ubah</a>
    <form method="POST" action="{{ $deleteUrl }}" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
        @csrf @method('DELETE')
        <button class="rounded-lg bg-red-50 px-2.5 py-1.5 text-xs font-medium text-red-700 hover:bg-red-100">Hapus</button>
    </form>
</div>
