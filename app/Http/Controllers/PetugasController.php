<?php

namespace App\Http\Controllers;

use App\Models\Report;
use App\Services\AuditLogService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PetugasController extends Controller
{
    private function owned(Report $report): Report
    {
        abort_unless($report->assigned_to_user_id === auth()->id(), 403);
        return $report;
    }

    public function index(): View
    {
        $reports = Report::where('assigned_to_user_id', auth()->id())->with('region')->latest('updated_at')->paginate(15);
        return view('internal.petugas.tasks', compact('reports'));
    }

    public function show(Report $report): View
    {
        $this->owned($report);
        return view('internal.petugas.show', ['report' => $report->load(['region', 'statusLogs.changedBy', 'evidences.uploader'])]);
    }

    public function status(Request $request, Report $report, AuditLogService $audit): RedirectResponse
    {
        $this->owned($report);
        $data = $request->validate(['handling_status' => 'required|in:ditugaskan,dalam_penanganan,selesai', 'handling_note' => 'required|string|max:2000']);
        $map = ['ditugaskan' => ['dalam_penanganan'], 'dalam_penanganan' => ['selesai']];
        abort_unless(in_array($data['handling_status'], $map[$report->handling_status] ?? [], true), 422, 'Urutan status tugas tidak valid.');
        $old = $report->handling_status;
        DB::transaction(function () use ($report, $data, $old, $audit): void {
            $report->update(['handling_status' => $data['handling_status'], 'field_notes' => $data['handling_note']]);
            $report->statusLogs()->create(['changed_by_user_id' => auth()->id(), 'previous_status' => $old, 'new_status' => $data['handling_status'], 'handling_note' => $data['handling_note'], 'changed_at' => now()]);
            $audit->record('ubah_status', $report, ['source' => 'petugas_lapangan'], ['handling_status' => $old], $data);
        });
        return back()->with('success', 'Status tugas dan catatan lapangan tersimpan.');
    }
}