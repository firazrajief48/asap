<?php

namespace App\Http\Controllers;

use App\Http\Requests\AssignReportRequest;
use App\Http\Requests\ChangeReportPriorityRequest;
use App\Http\Requests\StoreReportEvidenceRequest;
use App\Http\Requests\UpdateReportStatusRequest;
use App\Http\Requests\VerifyReportRequest;
use App\Models\Region;
use App\Models\Report;
use App\Services\AuditLogService;
use App\Services\EvidenceStorageService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class OperationalReportController extends Controller
{
    public function index(): View
    {
        $this->authorize('viewAny', Report::class);
        $filters = request()->only(['q', 'report_type', 'urgency_level', 'priority_level', 'handling_status', 'region_id', 'from', 'to']);
        $reports = Report::query()->with(['region', 'assignee', 'assignments' => fn ($q) => $q->latest()->limit(1)])
            ->when($filters['q'] ?? null, fn ($q, $value) => $q->where(fn ($query) => $query->where('ticket_code', 'like', "%{$value}%")->orWhere('description', 'like', "%{$value}%")))
            ->when($filters['report_type'] ?? null, fn ($q, $value) => $q->where('report_type', $value))
            ->when($filters['urgency_level'] ?? null, fn ($q, $value) => $q->where('urgency_level', $value))
            ->when($filters['priority_level'] ?? null, fn ($q, $value) => $q->where('priority_level', $value))
            ->when($filters['handling_status'] ?? null, fn ($q, $value) => $q->where('handling_status', $value))
            ->when($filters['region_id'] ?? null, fn ($q, $value) => $q->where('region_id', $value))
            ->when($filters['from'] ?? null, fn ($q, $value) => $q->whereDate('reported_at', '>=', $value))
            ->when($filters['to'] ?? null, fn ($q, $value) => $q->whereDate('reported_at', '<=', $value))
            ->orderByRaw("case priority_level when 'kritis' then 1 when 'tinggi' then 2 when 'sedang' then 3 else 4 end")
            ->latest('reported_at')->paginate(15)->withQueryString();

        return view('internal.reports.index', ['reports' => $reports, 'regions' => Region::active()->orderBy('name')->get(), 'filters' => $filters]);
    }

    public function show(Report $report): View
    {
        $this->authorize('view', $report);
        app(AuditLogService::class)->record('lihat_laporan_operasional', $report, [], [], [], true);
        return view('internal.reports.show', ['report' => $report->load(['region', 'assignee', 'assignments.assigner', 'assignments.assignee', 'statusLogs.changedBy', 'evidences.uploader'])]);
    }

    public function verify(VerifyReportRequest $request, Report $report, EvidenceStorageService $evidence, AuditLogService $audit): RedirectResponse
    {
        $data = $request->safe()->except('photo');
        DB::transaction(function () use ($report, $data, $request, $evidence, $audit): void {
            $old = $report->only(['latitude', 'longitude', 'occurred_at', 'urgency_level', 'field_notes', 'verified_at']);
            $previousStatus = $report->handling_status;
            $nextStatus = $previousStatus === 'baru' ? 'diverifikasi' : $previousStatus;
            $report->update([...$data, 'verified_at' => now(), 'handling_status' => $nextStatus]);
            if ($previousStatus !== $nextStatus) {
                $report->statusLogs()->create([
                    'changed_by_user_id' => auth()->id(), 'previous_status' => $previousStatus,
                    'new_status' => $nextStatus, 'handling_note' => $data['field_notes'], 'changed_at' => now(),
                ]);
            }
            if ($request->hasFile('photo')) $evidence->store($report, $request->file('photo'));
            $audit->record('verifikasi_laporan', $report, ['has_photo' => $request->hasFile('photo')], $old, $report->only(array_keys($old)), true);
        });
        return back()->with('success', 'Verifikasi laporan tersimpan.');
    }

    public function priority(ChangeReportPriorityRequest $request, Report $report, AuditLogService $audit): RedirectResponse
    {
        $old = ['priority_level' => $report->priority_level]; $report->update($request->validated());
        $audit->record('ubah_prioritas', $report, [], $old, ['priority_level' => $report->priority_level]);
        return back()->with('success', 'Prioritas diperbarui.');
    }

    public function assign(AssignReportRequest $request, Report $report, AuditLogService $audit): RedirectResponse
    {
        $data = $request->validated();
        DB::transaction(function () use ($data, $report, $audit): void {
            $assignment = $report->assignments()->create([...$data, 'assigned_by_user_id' => auth()->id(), 'assignment_status' => 'ditugaskan', 'assigned_at' => now()]);
            $old = ['handling_status' => $report->handling_status];
            $report->update([
                'assigned_to_user_id' => $data['assigned_to_user_id'] ?? null,
                ...($report->handling_status === 'diverifikasi' ? ['handling_status' => 'ditugaskan'] : []),
            ]);
            $audit->record('penugasan_laporan', $report, ['assignment_id' => $assignment->id, 'agency_name' => $data['agency_name']], $old, ['handling_status' => $report->handling_status]);
        });
        return back()->with('success', 'Penugasan dan koordinasi tercatat.');
    }

    public function status(UpdateReportStatusRequest $request, Report $report, AuditLogService $audit): RedirectResponse
    {
        $next = $request->validated(); $current = $report->handling_status;
        $allowed = ['baru' => ['diverifikasi', 'ditolak'], 'diverifikasi' => ['ditugaskan', 'ditolak'], 'ditugaskan' => ['dalam_penanganan', 'ditolak'], 'dalam_penanganan' => ['terkendali', 'ditolak'], 'terkendali' => ['selesai'], 'selesai' => [], 'ditolak' => []];
        abort_unless(in_array($next['handling_status'], $allowed[$current] ?? [], true), 422, "Transisi status {$current} ke {$next['handling_status']} tidak diperbolehkan.");
        DB::transaction(function () use ($report, $next, $current, $audit): void {
            $report->update(['handling_status' => $next['handling_status']]);
            $report->statusLogs()->create(['changed_by_user_id' => auth()->id(), 'previous_status' => $current, 'new_status' => $next['handling_status'], 'handling_note' => $next['handling_note'], 'changed_at' => now()]);
            $audit->record('ubah_status', $report, [], ['handling_status' => $current], $next);
        });
        return back()->with('success', 'Status dan catatan penanganan diperbarui.');
    }

    public function evidence(StoreReportEvidenceRequest $request, Report $report, EvidenceStorageService $storage): RedirectResponse
    {
        $storage->store($report, $request->file('file'));
        return back()->with('success', 'Dokumentasi bukti tersimpan untuk diteruskan sesuai kewenangan.');
    }

    public function forwardEvidence(Request $request, Report $report, AuditLogService $audit): RedirectResponse
    {
        abort_unless($report->report_type === 'dugaan_pembakaran' || $report->is_suspected_arson, 422, 'Penerusan hanya untuk kategori dugaan pembakaran.');
        $data = $request->validate(['evidence_id' => 'required|exists:report_evidences,id']);
        abort_unless($report->evidences()->whereKey($data['evidence_id'])->exists(), 404);
        $audit->record('penerusan_bukti_polri', $report, ['evidence_id' => $data['evidence_id'], 'target' => 'mitra_polri'], [], [], true, true);
        return back()->with('success', 'Bukti diteruskan secara tercatat kepada Mitra POLRI.');
    }
}