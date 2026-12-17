<?php

use App\Http\Controllers\Auth\InternalAuthController;
use App\Http\Controllers\PublicReportController;
use App\Http\Controllers\SmokeAdvisoryController;
use App\Http\Middleware\EnsureRole;
use App\Models\Report;
use App\Models\ReportEvidence;
use App\Services\AuditLogService;
use App\Services\EvidenceStorageService;
use App\Support\RoleSlug;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('informasi-asap', [SmokeAdvisoryController::class, 'publicInfo'])->name('public.smoke-advisories');

Route::prefix('public/reports')->controller(PublicReportController::class)->group(function (): void {
    Route::post('/', 'store')->middleware('throttle:5,10')->name('public.reports.store');
    Route::get('status/{ticketCode}', 'status')->middleware('throttle:30,1')->name('public.reports.status');
    Route::middleware('auth')->get('mine', 'mine')->name('public.reports.mine');
});

Route::prefix('internal/auth')->controller(InternalAuthController::class)->group(function (): void {
    Route::post('login', 'login')->middleware('guest')->name('internal.login');
    Route::post('logout', 'logout')->middleware('auth')->name('internal.logout');
});

Route::middleware(['auth', EnsureRole::class.':'.implode(',', RoleSlug::INTERNAL)])->prefix('internal')->group(function (): void {
    Route::get('informasi-asap', [SmokeAdvisoryController::class, 'index'])->name('internal.smoke-advisories.index');
    Route::get('informasi-asap/tambah', [SmokeAdvisoryController::class, 'create'])->name('internal.smoke-advisories.create');
    Route::post('informasi-asap', [SmokeAdvisoryController::class, 'store'])->name('internal.smoke-advisories.store');
    Route::get('informasi-asap/{smokeAdvisory}/ubah', [SmokeAdvisoryController::class, 'edit'])->name('internal.smoke-advisories.edit');
    Route::put('informasi-asap/{smokeAdvisory}', [SmokeAdvisoryController::class, 'update'])->name('internal.smoke-advisories.update');
    Route::patch('informasi-asap/{smokeAdvisory}/arsipkan', [SmokeAdvisoryController::class, 'archive'])->name('internal.smoke-advisories.archive');

    Route::get('reports/{report}/evidence/{evidence}', function (Report $report, ReportEvidence $evidence, EvidenceStorageService $storage) {
        abort_unless($evidence->report_id === $report->id, 404);
        request()->user()->can('viewEvidence', $report) || abort(403);
        $file = $storage->download($evidence);
        return response($file['contents'], 200, ['Content-Type' => $file['mime'], 'Content-Disposition' => 'attachment; filename="'.addslashes($file['filename']).'"', 'X-Content-Type-Options' => 'nosniff']);
    })->name('internal.reports.evidence.download');

    Route::post('reports/{report}/evidence', function (Request $request, Report $report, EvidenceStorageService $storage) {
        $request->user()->can('viewEvidence', $report) || abort(403);
        $request->validate(['file' => ['required', 'file', 'max:10240', 'mimes:jpg,jpeg,png,webp']]);
        return response()->json($storage->store($report, $request->file('file')), 201);
    })->middleware('throttle:10,1')->name('internal.reports.evidence.store');

    Route::post('reports/{report}/audit/{action}', function (Request $request, Report $report, string $action, AuditLogService $audit) {
        abort_unless(in_array($action, ['verifikasi', 'ubah_prioritas', 'penugasan', 'ubah_status', 'eskalasi', 'kelola_info_asap'], true), 404);
        abort_unless($request->user()->can(match ($action) { 'verifikasi' => 'verify', 'ubah_prioritas' => 'changePriority', 'penugasan' => 'assign', 'ubah_status' => 'changeStatus', 'eskalasi' => 'escalate', default => 'view' }, $report), 403);
        $audit->record($action, $report, ['payload_keys' => array_keys($request->except(['password', 'token']))], [], [], true);
        return response()->json(['message' => 'Aksi dicatat.']);
    })->name('internal.reports.audit');
});