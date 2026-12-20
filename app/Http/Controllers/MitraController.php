<?php

namespace App\Http\Controllers;

use App\Models\Escalation;
use App\Models\MitraReportNote;
use App\Models\Report;
use App\Models\ReportAssignment;
use App\Models\ReportEvidence;
use App\Models\SmokeAdvisory;
use App\Services\AuditLogService;
use App\Services\EvidenceStorageService;
use App\Support\RoleSlug;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MitraController extends Controller
{
    public function bnpbDashboard(): View
    {
        $reports = Report::with('region')->where(fn ($q) => $q->highPriority()->orWhereHas('escalations', fn ($e) => $e->open()))->latest('reported_at')->get();
        return view('internal.mitra.bnpb.dashboard', [
            'reports' => $reports,
            'affectedRegions' => $reports->pluck('region.name')->filter()->countBy(),
            'points' => $reports->whereNotNull('latitude')->whereNotNull('longitude'),
            'escalated' => $reports->filter(fn ($r) => $r->escalations->isNotEmpty()),
        ]);
    }

    public function bnpbReport(Report $report): View
    {
        abort_unless($report->priority_level === 'tinggi' || $report->priority_level === 'kritis' || $report->escalations()->open()->exists(), 404);
        return view('internal.mitra.bnpb.report', ['report' => $report->load('region')]);
    }

    private function polriQuery()
    {
        return Report::query()->where('report_type', 'dugaan_pembakaran')->whereHas('assignments', fn ($q) => $q->where('agency_name', 'POLRI'));
    }

    private function polriReport(Report $report): Report
    {
        abort_unless($report->report_type === 'dugaan_pembakaran' && $report->assignments()->where('agency_name', 'POLRI')->exists(), 403);
        return $report;
    }

    public function polriIndex(): View { return view('internal.mitra.polri.index', ['reports' => $this->polriQuery()->with('region')->latest('reported_at')->paginate(15)]); }

    public function polriShow(Report $report): View
    {
        $this->polriReport($report);
        return view('internal.mitra.polri.show', ['report' => $report->load(['region', 'evidences', 'mitraNotes.user'])]);
    }

    public function polriNote(Request $request, Report $report): RedirectResponse
    {
        $this->polriReport($report);
        $data = $request->validate(['note' => ['required', 'string', 'max:3000']]);
        MitraReportNote::create(['report_id' => $report->id, 'user_id' => $request->user()->id, 'agency_name' => 'POLRI', 'note' => $data['note']]);
        return back()->with('success', 'Catatan koordinasi awal tersimpan.');
    }

    public function polriEvidence(Report $report, ReportEvidence $evidence, EvidenceStorageService $storage)
    {
        $this->polriReport($report);
        abort_unless($evidence->report_id === $report->id, 404);
        return response($storage->download($evidence)['contents'], 200, ['Content-Type' => $evidence->mime_type, 'Content-Disposition' => 'inline; filename="'.$evidence->original_filename.'"', 'X-Content-Type-Options' => 'nosniff']);
    }

    private function bpbdAssignmentsQuery()
    {
        return ReportAssignment::query()->where('agency_name', 'Dinas Pemadam Kebakaran/BPBD')->with(['report.region', 'assignee'])->latest('assigned_at');
    }

    public function bpbdIndex(): View { return view('internal.mitra.bpbd.index', ['assignments' => $this->bpbdAssignmentsQuery()->paginate(15)]); }

    public function bpbdShow(Report $report): View
    {
        abort_unless($report->assignments()->where('agency_name', 'Dinas Pemadam Kebakaran/BPBD')->exists(), 403);
        return view('internal.mitra.bpbd.show', ['report' => $report->load(['region', 'assignments', 'statusLogs.changedBy', 'mitraNotes.user'])]);
    }

    public function bpbdUpdate(Request $request, Report $report, AuditLogService $audit): RedirectResponse
    {
        abort_unless($report->assignments()->where('agency_name', 'Dinas Pemadam Kebakaran/BPBD')->exists(), 403);
        $data = $request->validate(['assignment_status' => ['required', 'in:diterima,dalam_perjalanan,di_lokasi,selesai'], 'handling_status' => ['required', 'in:ditugaskan,dalam_penanganan,terkendali,selesai'], 'note' => ['required', 'string', 'max:3000']]);
        $assignment = $report->assignments()->where('agency_name', 'Dinas Pemadam Kebakaran/BPBD')->latest('assigned_at')->firstOrFail();
        $assignment->update(['assignment_status' => $data['assignment_status']]);
        $report->update(['handling_status' => $data['handling_status'], 'field_notes' => $data['note']]);
        MitraReportNote::create(['report_id' => $report->id, 'user_id' => $request->user()->id, 'agency_name' => 'Dinas Pemadam Kebakaran/BPBD', 'note' => $data['note']]);
        $audit->record('pembaruan_penanganan_mitra', $report, ['agency' => 'BPBD/Damkar'], [], $data);
        return back()->with('success', 'Status unit dan catatan lapangan diperbarui.');
    }
}