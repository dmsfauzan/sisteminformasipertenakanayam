<?php

namespace App\Http\Controllers;

use App\Models\FeedSchedule;
use App\Models\Flock;
use App\Models\VaccinationSchedule;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function index(Request $request): View|Response
    {
        $request->validate([
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date', 'after_or_equal:from'],
            'flock_id' => ['nullable', 'integer', 'exists:flocks,id'],
            'chicken_type' => ['nullable', Rule::in(['Broiler', 'Layer', 'Ayam Kampung'])],
            'status' => ['nullable', Rule::in(['aktif', 'selesai'])],
            'feed_status' => ['nullable', Rule::in(['terjadwal', 'selesai', 'terlewat'])],
            'vaccination_status' => ['nullable', Rule::in(['terjadwal', 'selesai', 'terlewat', 'dibatalkan'])],
        ]);

        $flocks = Flock::query()
            ->when($request->chicken_type, fn ($q, $v) => $q->where('chicken_type', $v))
            ->when($request->status, fn ($q, $v) => $q->where('status', $v))
            ->orderBy('name')
            ->get();

        $feed = FeedSchedule::with('flock')
            ->when($request->from, fn ($q, $v) => $q->whereDate('feed_date', '>=', $v))
            ->when($request->to, fn ($q, $v) => $q->whereDate('feed_date', '<=', $v))
            ->when($request->flock_id, fn ($q, $v) => $q->where('flock_id', $v))
            ->when(in_array($request->feed_status, ['terjadwal', 'selesai', 'terlewat'], true), fn ($q) => $q->where('status', $request->feed_status))
            ->latest('feed_date')
            ->get();

        $vaccinations = VaccinationSchedule::with('flock')
            ->when($request->from, fn ($q, $v) => $q->whereDate('scheduled_date', '>=', $v))
            ->when($request->to, fn ($q, $v) => $q->whereDate('scheduled_date', '<=', $v))
            ->when($request->flock_id, fn ($q, $v) => $q->where('flock_id', $v))
            ->when(in_array($request->vaccination_status, ['terjadwal', 'selesai', 'terlewat', 'dibatalkan'], true), fn ($q) => $q->where('status', $request->vaccination_status))
            ->latest('scheduled_date')
            ->get();

        if ($request->boolean('csv')) {
            return $this->csv($flocks, $feed, $vaccinations);
        }

        return view('reports.index', [
            'flocks' => $flocks,
            'flockOptions' => Flock::orderBy('name')->get(),
            'feed' => $feed,
            'vaccinations' => $vaccinations,
        ]);
    }

    private function csv($flocks, $feed, $vaccinations): Response
    {
        $lines = collect([['Jenis', 'Kelompok', 'Tanggal', 'Keterangan', 'Status']]);

        foreach ($flocks as $flock) {
            $lines->push(['Kelompok', $flock->name, $flock->started_at->format('d-m-Y'), $flock->code.' | '.$flock->chicken_type.' | '.$flock->quantity.' ekor | '.$flock->coop.' | '.$flock->age.' hari', $flock->status]);
        }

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
