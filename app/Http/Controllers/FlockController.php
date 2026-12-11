<?php

namespace App\Http\Controllers;

use App\Http\Requests\FlockRequest;
use App\Models\Flock;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FlockController extends Controller
{
    public function index(Request $request): View
    {
        $flocks = Flock::query()->when($request->search, fn ($q, $search) => $q->where(fn ($q) => $q->where('name', 'like', "%{$search}%")->orWhere('code', 'like', "%{$search}%")))->when($request->status, fn ($q, $status) => $q->where('status', $status))->latest()->paginate(15)->withQueryString();

        return view('flocks.index', compact('flocks'));
    }

    public function create(): View
    {
        return view('flocks.form', ['flock' => new Flock]);
    }

    public function store(FlockRequest $request): RedirectResponse
    {
        Flock::create($request->validated() + ['created_by' => auth()->id(), 'updated_by' => auth()->id()]);

        return redirect()->route('flocks.index')->with('success', 'Data ternak berhasil ditambahkan.');
    }

    public function edit(Flock $flock): View
    {
        return view('flocks.form', compact('flock'));
    }

    public function update(FlockRequest $request, Flock $flock): RedirectResponse
    {
        $flock->update($request->validated() + ['updated_by' => auth()->id()]);

        return redirect()->route('flocks.index')->with('success', 'Data ternak berhasil diperbarui.');
    }

    public function destroy(Flock $flock): RedirectResponse
    {
        $flock->update(['status' => 'selesai', 'updated_by' => auth()->id()]);
        $flock->delete();

        return back()->with('success', 'Kelompok ternak berhasil diarsipkan.');
    }
}
