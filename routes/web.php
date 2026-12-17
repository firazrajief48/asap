<?php

use App\Http\Controllers\Auth\InternalAuthController;
use App\Http\Controllers\PublicReportController;
use App\Http\Controllers\SmokeAdvisoryController;
use App\Http\Controllers\OperationalReportController;
use App\Http\Controllers\LeadershipDashboardController;
use App\Http\Middleware\EnsureRole;
use App\Models\Report;
use App\Models\ReportEvidence;
use App\Services\AuditLogService;
use App\Services\EvidenceStorageService;
use App\Support\RoleSlug;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Collection;

Route::get('/', fn () => view('public.home', ['advisories' => new Collection()]))->name('public.home');
Route::view('lapor', 'public.report')->name('public.reports.form');
Route::view('cek-tiket', 'public.status')->name('public.reports.status-form');
Route::view('internal/login', 'auth.login')->name('internal.login.form');

Route::get('informasi-asap', [SmokeAdvisoryController::class, 'publicInfo'])->name('public.smoke-advisories');

Route::prefix('public/reports')->controller(PublicReportController::class)->group(function (): void {
    Route::post('/', 'store')->middleware('throttle:5,10')->name('public.reports.store');
    Route::get('status/{ticketCode}', 'status')->middleware('throttle:30,1')->name('public.reports.status');
    Route::middleware('auth')->get('mine', 'mine')->name('public.reports.mine');
});

Route::prefix('internal/auth')->controller(InternalAuthController::class)->group(function (): void {
    Route::post('login', 'login')->middleware(['guest', 'throttle:6,1'])->name('internal.login');
    Route::post('logout', 'logout')->middleware('auth')->name('internal.logout');
});

Route::middleware(['auth', EnsureRole::class.':'.implode(',', RoleSlug::INTERNAL)])->prefix('internal')->group(function (): void {
    Route::middleware(EnsureRole::class.':'.implode(',', [RoleSlug::ADMIN_DINAS, RoleSlug::OPERATOR_PUSAT, RoleSlug::BPBD_DAMKAR]))->group(function (): void {
        Route::get('informasi-asap', [SmokeAdvisoryController::class, 'index'])->name('internal.smoke-advisories.index');
        Route::get('informasi-asap/tambah', [SmokeAdvisoryController::class, 'create'])->name('internal.smoke-advisories.create');
        Route::post('informasi-asap', [SmokeAdvisoryController::class, 'store'])->name('internal.smoke-advisories.store');
        Route::get('informasi-asap/{smokeAdvisory}/ubah', [SmokeAdvisoryController::class, 'edit'])->name('internal.smoke-advisories.edit');
        Route::put('informasi-asap/{smokeAdvisory}', [SmokeAdvisoryController::class, 'update'])->name('internal.smoke-advisories.update');
        Route::patch('informasi-asap/{smokeAdvisory}/arsipkan', [SmokeAdvisoryController::class, 'archive'])->name('internal.smoke-advisories.archive');
    });

    Route::controller(OperationalReportController::class)->prefix('operasional/laporan')->group(function (): void {
        Route::get('/', 'index')->name('internal.operational-reports.index');
        Route::get('{report}', 'show')->name('internal.operational-reports.show');
        Route::post('{report}/verifikasi', 'verify')->name('internal.operational-reports.verify');
        Route::patch('{report}/prioritas', 'priority')->name('internal.operational-reports.priority');
        Route::post('{report}/penugasan', 'assign')->name('internal.operational-reports.assign');
        Route::patch('{report}/status', 'status')->name('internal.operational-reports.status');
        Route::post('{report}/bukti', 'evidence')->name('internal.operational-reports.evidence');
    });

    Route::controller(LeadershipDashboardController::class)->prefix('pimpinan')->group(function (): void {
        Route::get('dashboard', 'dashboard')->name('internal.leadership.dashboard');
        Route::get('dashboard/export.csv', 'export')->name('internal.leadership.export');
        Route::get('peta-sebaran', 'map')->name('internal.leadership.map');
    });

    Route::get('reports/{report}/evidence/{evidence}', function (Report $report, ReportEvidence $evidence, EvidenceStorageService $storage) {
        abort_unless($evidence->report_id === $report->id, 404);
        request()->user()->can('viewEvidence', $report) || abort(403);
        $file = $storage->download($evidence);
        return response($file['contents'], 200, ['Content-Type' => $file['mime'], 'Content-Disposition' => 'attachment; filename="'.$file['filename'].'"', 'X-Content-Type-Options' => 'nosniff']);
    })->name('internal.reports.evidence.download');

});