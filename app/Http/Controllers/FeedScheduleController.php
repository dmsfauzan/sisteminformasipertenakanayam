<?php

namespace App\Http\Controllers;

use App\Http\Requests\FeedScheduleRequest;
use App\Models\FeedSchedule;
use App\Models\Flock;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FeedScheduleController extends Controller
{
    public function index(Request $request): View
    {
        FeedSchedule::where('status', 'terjadwal')->whereDate('feed_date', '<', today())->update(['status' => 'terlewat']);
        $schedules = FeedSchedule::with('flock')->when($request->date, fn ($q, $v) => $q->whereDate('feed_date', $v))->when($request->flock_id, fn ($q, $v) => $q->where('flock_id', $v))->when($request->status, fn ($q, $v) => $q->where('status', $v))->when($request->feed_type, fn ($q, $v) => $q->where('feed_type', 'like', "%{$v}%"))->orderByDesc('feed_date')->orderByDesc('feed_time')->paginate(15)->withQueryString();

        return view('feed.index', ['schedules' => $schedules, 'flocks' => Flock::orderBy('name')->get()]);
    }

    public function create(): View
    {
        return view('feed.form', ['schedule' => new FeedSchedule, 'flocks' => Flock::where('status', 'aktif')->orderBy('name')->get()]);
    }

    public function store(FeedScheduleRequest $request): RedirectResponse
    {
        $data = $request->validated() + ['created_by' => auth()->id(), 'updated_by' => auth()->id()];
        $data = $this->completionData($data);
        FeedSchedule::create($data);

        return redirect()->route('feed.index')->with('success', 'Jadwal pakan berhasil ditambahkan.');
    }

    public function edit(FeedSchedule $feed): View
    {
        return view('feed.form', ['schedule' => $feed, 'flocks' => Flock::orderBy('name')->get()]);
    }

    public function update(FeedScheduleRequest $request, FeedSchedule $feed): RedirectResponse
    {
        $data = $request->validated() + ['updated_by' => auth()->id()];
        $feed->update($this->completionData($data, $feed));

        return redirect()->route('feed.index')->with('success', 'Jadwal pakan berhasil diperbarui.');
    }

    public function destroy(FeedSchedule $feed): RedirectResponse
    {
        $feed->delete();

        return back()->with('success', 'Jadwal pakan berhasil dihapus.');
    }

    public function complete(FeedSchedule $feed): RedirectResponse
    {
        if ($feed->status === 'selesai') {
            return back()->with('success', 'Pemberian pakan sudah ditandai selesai.');
        }

        $feed->update(['status' => 'selesai', 'completed_at' => now(), 'completed_by' => auth()->id(), 'updated_by' => auth()->id()]);

        return back()->with('success', 'Pemberian pakan ditandai selesai.');
    }

    private function completionData(array $data, ?FeedSchedule $feed = null): array
    {
        if ($data['status'] === 'selesai' && $feed?->status !== 'selesai') {
            $data['completed_at'] = now();
            $data['completed_by'] = auth()->id();
        }

        if ($data['status'] !== 'selesai') {
            $data['completed_at'] = null;
            $data['completed_by'] = null;
        }

        return $data;
    }
}
