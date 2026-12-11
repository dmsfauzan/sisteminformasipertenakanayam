<?php

namespace App\Http\Controllers;

use App\Models\FeedSchedule;
use App\Models\Flock;
use App\Models\VaccinationSchedule;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $todayFeed = FeedSchedule::whereDate('feed_date', today());

        return view('dashboard', [
            'population' => Flock::where('status', 'aktif')->sum('quantity'),
            'activeFlocks' => Flock::where('status', 'aktif')->count(),
            'todayTotal' => (clone $todayFeed)->count(),
            'todayDone' => (clone $todayFeed)->where('status', 'selesai')->count(),
            'vaccinations' => VaccinationSchedule::with('flock')->whereIn('status', ['terjadwal', 'terlewat'])->whereDate('scheduled_date', '<=', today()->addDays(7))->orderBy('scheduled_date')->take(6)->get(),
            'flocks' => Flock::where('status', 'aktif')->latest()->take(6)->get(),
            'activities' => collect()->merge(FeedSchedule::with('flock')->latest()->take(4)->get()->map(fn ($item) => ['label' => 'Pakan: '.$item->flock->name, 'date' => $item->created_at]))->merge(VaccinationSchedule::with('flock')->latest()->take(4)->get()->map(fn ($item) => ['label' => 'Imunisasi: '.$item->flock->name, 'date' => $item->created_at]))->sortByDesc('date')->take(6),
        ]);
    }
}
