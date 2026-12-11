<?php

namespace App\Http\Controllers;

use App\Models\FeedSchedule;
use App\Models\Flock;
use App\Models\VaccinationSchedule;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function index(Request $request): View|Response
    {
        $flocks = Flock::query()->when($request->chicken_type, fn ($q, $v) => $q->where('chicken_type', $v))->when($request->status, fn ($q, $v) => $q->where('status', $v))->orderBy('name')->get();
        $feed = FeedSchedule::with('flock')->when($request->from, fn ($q, $v) => $q->whereDate('feed_date', '>=', $v))->when($request->to, fn ($q, $v) => $q->whereDate('feed_date', '<=', $v))->when($request->flock_id, fn ($q, $v) => $q->where('flock_id', $v))->when($request->status, fn ($q, $v) => $q->where('status', $v))->latest('feed_date')->get();
        $vaccinations = VaccinationSchedule::with('flock')->when($request->from, fn ($q, $v) => $q->whereDate('scheduled_date', '>=', $v))->when($request->to, fn ($q, $v) => $q->whereDate('scheduled_date', '<=', $v))->when($request->flock_id, fn ($q, $v) => $q->where('flock_id', $v))->when($request->status, fn ($q, $v) => $q->where('status', $v))->latest('scheduled_date')->get();
        if ($request->boolean('csv')) {
            return $this->csv($feed, $vaccinations);
        }

        return view('reports.index', compact('flocks', 'feed', 'vaccinations'));
    }

    private function csv($feed, $vaccinations): Response
    {
        $lines = collect([['Jenis', 'Kelompok', 'Tanggal', 'Keterangan', 'Status']]);
        foreach ($feed as $item) {
            $lines->push(['Pakan', $item->flock->name, $item->feed_date->format('d-m-Y'), $item->feed_type.' '.$item->quantity.' '.$item->unit, $item->status]);
        }
        foreach ($vaccinations as $item) {
            $lines->push(['Imunisasi', $item->flock->name, $item->scheduled_date->format('d-m-Y'), $item->vaccine_name, $item->status]);
        }
        $sanitize = fn (string $value): string => preg_match('/^[=+\-@]/', $value) ? "'".$value : $value;
        $csv = $lines->map(fn ($row) => implode(',', array_map(fn ($value) => '"'.str_replace('"', '""', $sanitize((string) $value)).'"', $row)))->implode("\n");

        return response("\xEF\xBB\xBF".$csv, 200, ['Content-Type' => 'text/csv; charset=UTF-8', 'Content-Disposition' => 'attachment; filename="laporan-peternakan.csv"']);
    }
}
