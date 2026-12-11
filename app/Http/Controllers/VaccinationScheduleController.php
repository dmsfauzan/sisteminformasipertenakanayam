<?php

namespace App\Http\Controllers;

use App\Http\Requests\VaccinationScheduleRequest;
use App\Models\Flock;
use App\Models\VaccinationSchedule;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class VaccinationScheduleController extends Controller
{
    public function index(Request $request): View
    {
        VaccinationSchedule::where('status', 'terjadwal')->whereDate('scheduled_date', '<', today())->update(['status' => 'terlewat']);
        $schedules = VaccinationSchedule::with('flock')->when($request->from, fn ($q, $v) => $q->whereDate('scheduled_date', '>=', $v))->when($request->to, fn ($q, $v) => $q->whereDate('scheduled_date', '<=', $v))->when($request->flock_id, fn ($q, $v) => $q->where('flock_id', $v))->when($request->status, fn ($q, $v) => $q->where('status', $v))->when($request->vaccine, fn ($q, $v) => $q->where('vaccine_name', 'like', "%{$v}%"))->orderByDesc('scheduled_date')->paginate(15)->withQueryString();

        return view('vaccinations.index', ['schedules' => $schedules, 'flocks' => Flock::orderBy('name')->get()]);
    }

    public function create(): View
    {
        return view('vaccinations.form', ['schedule' => new VaccinationSchedule, 'flocks' => Flock::where('status', 'aktif')->orderBy('name')->get()]);
    }

    public function store(VaccinationScheduleRequest $request): RedirectResponse
    {
        VaccinationSchedule::create($request->validated() + ['created_by' => auth()->id(), 'updated_by' => auth()->id()]);

        return redirect()->route('vaccinations.index')->with('success', 'Jadwal imunisasi berhasil ditambahkan.');
    }

    public function edit(VaccinationSchedule $vaccination): View
    {
        return view('vaccinations.form', ['schedule' => $vaccination, 'flocks' => Flock::orderBy('name')->get()]);
    }

    public function update(VaccinationScheduleRequest $request, VaccinationSchedule $vaccination): RedirectResponse
    {
        $vaccination->update($request->validated() + ['updated_by' => auth()->id()]);

        return redirect()->route('vaccinations.index')->with('success', 'Jadwal imunisasi berhasil diperbarui.');
    }

    public function destroy(VaccinationSchedule $vaccination): RedirectResponse
    {
        $vaccination->delete();

        return back()->with('success', 'Jadwal imunisasi berhasil dihapus.');
    }

    public function complete(VaccinationSchedule $vaccination): RedirectResponse
    {
        $vaccination->update(['status' => 'selesai', 'completed_at' => now(), 'completed_by' => auth()->id(), 'updated_by' => auth()->id()]);

        return back()->with('success', 'Imunisasi ditandai selesai.');
    }
}
