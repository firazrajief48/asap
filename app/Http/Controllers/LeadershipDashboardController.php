<?php

namespace App\Http\Controllers;

use App\Models\Report;
use App\Models\Escalation;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class LeadershipDashboardController extends Controller
{
    public function dashboard(): View
    {
        $this->ensureLeadershipAccess();
        $query = $this->filteredReports();
        $total = (clone $query)->count();
        $completed = (clone $query)->where('handling_status', 'selesai')->count();
        $overdue = (clone $query)->whereIn('priority_level', ['tinggi', 'kritis'])->whereNotIn('handling_status', ['selesai', 'ditolak'])->whereHas('escalations', fn ($q) => $q->where('status', '!=', 'selesai'))->count();
        $response = (clone $query)->whereNotNull('verified_at')->selectRaw('AVG(TIMESTAMPDIFF(MINUTE, reported_at, verified_at)) AS average_minutes')->value('average_minutes');

        return view('internal.leadership.dashboard', [
            'filters' => request()->only(['from', 'to']),
            'metrics' => compact('total', 'completed', 'overdue', 'response'),
            'byCategory' => (clone $query)->select('report_type', DB::raw('COUNT(*) AS total'))->groupBy('report_type')->orderByDesc('total')->get(),
            'byUrgency' => (clone $query)->select('urgency_level', DB::raw('COUNT(*) AS total'))->groupBy('urgency_level')->orderByDesc('total')->get(),
            'byStatus' => (clone $query)->select('handling_status', DB::raw('COUNT(*) AS total'))->groupBy('handling_status')->orderByDesc('total')->get(),
            'byRegion' => (clone $query)->leftJoin('regions', 'regions.id', '=', 'reports.region_id')->selectRaw("COALESCE(regions.name, 'Belum dipetakan') AS region_name, COUNT(reports.id) AS total")->groupBy('regions.id', 'regions.name')->orderByDesc('total')->get(),
            'affectedRegions' => (clone $query)->whereNotNull('region_id')->distinct()->count('region_id'),
        ]);
    }

    public function export(): Response
    {
        $this->ensureLeadershipAccess();
        $reports = $this->filteredReports()->with('region')->orderByDesc('reported_at')->get();
        $lines = [['Tiket', 'Kategori', 'Urgensi', 'Prioritas', 'Status', 'Wilayah', 'Dilaporkan', 'Diverifikasi', 'Respons (menit)', 'Latitude', 'Longitude']];
        foreach ($reports as $report) {
            $minutes = $report->verified_at ? $report->reported_at->diffInMinutes($report->verified_at) : null;
            $lines[] = [$report->ticket_code, $report->report_type, $report->urgency_level, $report->priority_level, $report->handling_status, $report->region?->name ?? 'Belum dipetakan', $report->reported_at?->toDateTimeString(), $report->verified_at?->toDateTimeString(), $minutes, $report->latitude, $report->longitude];
        }
        $csv = implode("\r\n", array_map(fn ($row) => implode(',', array_map(fn ($value) => '"'.str_replace('"', '""', (string) $value).'"', $row)), $lines));

        return response($csv, 200, ['Content-Type' => 'text/csv; charset=UTF-8', 'Content-Disposition' => 'attachment; filename="rekap-laporan-'.now()->format('Ymd-His').'.csv"']);
    }

    public function map(): View
    {
        $this->ensureLeadershipAccess();
        $reports = $this->filteredReports()->with('region')->whereNotNull('latitude')->whereNotNull('longitude')->latest('reported_at')->get();
        return view('internal.leadership.map', ['reports' => $reports, 'filters' => request()->only(['from', 'to'])]);
    }

    public function escalations(): View
    {
        $this->ensureLeadershipAccess();
        return view('internal.leadership.escalations', ['escalations' => Escalation::with(['report.region', 'rule'])->open()->latest('triggered_at')->paginate(20)]);
    }

    private function filteredReports()
    {
        return Report::query()
            ->when(request('from'), fn ($query, $from) => $query->whereDate('reported_at', '>=', $from))
            ->when(request('to'), fn ($query, $to) => $query->whereDate('reported_at', '<=', $to));
    }

    private function ensureLeadershipAccess(): void
    {
        abort_unless(request()->user()->hasRole('pimpinan'), 403);
    }
}