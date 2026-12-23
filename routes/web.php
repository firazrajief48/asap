<?php

use App\Http\Controllers\Auth\InternalAuthController;
use App\Http\Controllers\PublicReportController;
use App\Http\Controllers\SmokeAdvisoryController;
use App\Http\Controllers\OperationalReportController;
use App\Http\Controllers\LeadershipDashboardController;
use App\Http\Controllers\InternalDashboardController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\PetugasController;
use App\Http\Controllers\MitraController;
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
    // Keep the historical endpoint working, but make /internal/login the
    // canonical form action so a normal Laravel POST receives a redirect.
    Route::post('login', 'login')->middleware(['guest', 'throttle:6,1']);
    Route::post('logout', 'logout')->middleware('auth')->name('internal.logout');
});

Route::post('internal/login', [InternalAuthController::class, 'login'])
    ->middleware(['guest', 'throttle:6,1'])
    ->name('internal.login');

Route::middleware('auth')->controller(InternalDashboardController::class)->group(function (): void {
    Route::get('admin/dashboard', 'show')->middleware(EnsureRole::class.':'.RoleSlug::ADMIN_DINAS)->name('internal.admin.dashboard');
    Route::get('pimpinan/dashboard', [LeadershipDashboardController::class, 'dashboard'])->middleware(EnsureRole::class.':'.RoleSlug::PIMPINAN)->name('internal.pimpinan.dashboard');
    Route::get('operator/dashboard', 'show')->middleware(EnsureRole::class.':'.RoleSlug::OPERATOR_PUSAT)->name('internal.operator.dashboard');
    Route::get('petugas/tugas', [\App\Http\Controllers\PetugasController::class, 'index'])->middleware(EnsureRole::class.':'.RoleSlug::PETUGAS_LAPANGAN)->name('internal.petugas.tasks');
    Route::get('mitra/bnpb/dashboard', [MitraController::class, 'bnpbDashboard'])->middleware(EnsureRole::class.':'.RoleSlug::BNPB)->name('internal.mitra.bnpb.dashboard');
    Route::get('mitra/bnpb/laporan/{report}', [MitraController::class, 'bnpbReport'])->middleware(EnsureRole::class.':'.RoleSlug::BNPB)->name('internal.mitra.bnpb.report');
    Route::get('mitra/polri/dugaan-pembakaran', [MitraController::class, 'polriIndex'])->middleware(EnsureRole::class.':'.RoleSlug::POLRI)->name('internal.mitra.polri.burning');
    Route::get('mitra/polri/dugaan-pembakaran/{report}', [MitraController::class, 'polriShow'])->middleware(EnsureRole::class.':'.RoleSlug::POLRI)->name('internal.mitra.polri.report');
    Route::post('mitra/polri/dugaan-pembakaran/{report}/catatan', [MitraController::class, 'polriNote'])->middleware(EnsureRole::class.':'.RoleSlug::POLRI)->name('internal.mitra.polri.note');
    Route::get('mitra/polri/dugaan-pembakaran/{report}/bukti/{evidence}', [MitraController::class, 'polriEvidence'])->middleware(EnsureRole::class.':'.RoleSlug::POLRI)->name('internal.mitra.polri.evidence');
    Route::get('mitra/bpbd/penugasan', [MitraController::class, 'bpbdIndex'])->middleware(EnsureRole::class.':'.RoleSlug::BPBD_DAMKAR)->name('internal.mitra.bpbd.assignments');
    Route::get('mitra/bpbd/penugasan/{report}', [MitraController::class, 'bpbdShow'])->middleware(EnsureRole::class.':'.RoleSlug::BPBD_DAMKAR)->name('internal.mitra.bpbd.report');
    Route::patch('mitra/bpbd/penugasan/{report}', [MitraController::class, 'bpbdUpdate'])->middleware(EnsureRole::class.':'.RoleSlug::BPBD_DAMKAR)->name('internal.mitra.bpbd.update');
});

// URL kerja yang singkat dan sesuai pembagian empat role utama.
Route::middleware(['auth', EnsureRole::class.':'.RoleSlug::ADMIN_DINAS])->prefix('admin')->group(function (): void {
    Route::get('users', [AdminController::class, 'users'])->name('admin.users');
    Route::post('users', [AdminController::class, 'storeUser'])->name('admin.users.store');
    Route::patch('users/{user}/toggle', [AdminController::class, 'toggleUser'])->name('admin.users.toggle');
    Route::get('sla', [AdminController::class, 'sla'])->name('admin.sla');
    Route::patch('sla/{slaRule}', [AdminController::class, 'updateSla'])->name('admin.sla.update');
    Route::get('audit-log', [AdminController::class, 'audit'])->name('admin.audit');
    Route::get('audit-logs', [AdminController::class, 'audit'])->name('admin.audit.logs');
});

Route::middleware(['auth', EnsureRole::class.':'.RoleSlug::PIMPINAN])->prefix('pimpinan')->controller(LeadershipDashboardController::class)->group(function (): void {
    Route::get('dashboard', 'dashboard')->name('pimpinan.dashboard');
    Route::get('dashboard/export.csv', 'export')->name('pimpinan.export');
    Route::get('peta-sebaran', 'map')->name('pimpinan.map');
    Route::get('eskalasi', 'escalations')->name('pimpinan.escalations');
});

Route::middleware(['auth', EnsureRole::class.':'.implode(',', [RoleSlug::ADMIN_DINAS, RoleSlug::OPERATOR_PUSAT])])->prefix('operator')->group(function (): void {
    Route::get('laporan', [OperationalReportController::class, 'index'])->name('operator.reports.index');
    Route::get('laporan/{report}', [OperationalReportController::class, 'show'])->name('operator.reports.show');
});

Route::middleware(['auth', EnsureRole::class.':'.RoleSlug::PETUGAS_LAPANGAN])->prefix('petugas')->controller(PetugasController::class)->group(function (): void {
    Route::get('tugas/{report}', 'show')->name('petugas.tasks.show');
    Route::patch('tugas/{report}/status', 'status')->name('petugas.tasks.status');
});

Route::middleware(['auth', EnsureRole::class.':'.implode(',', RoleSlug::INTERNAL)])->prefix('internal')->group(function (): void {
    Route::prefix('admin')->middleware(EnsureRole::class.':'.RoleSlug::ADMIN_DINAS)->group(function (): void {
        Route::get('users', [AdminController::class, 'users'])->name('internal.admin.users');
        Route::post('users', [AdminController::class, 'storeUser'])->name('internal.admin.users.store');
        Route::patch('users/{user}/toggle', [AdminController::class, 'toggleUser'])->name('internal.admin.users.toggle');
        Route::get('sla', [AdminController::class, 'sla'])->name('internal.admin.sla');
        Route::patch('sla/{slaRule}', [AdminController::class, 'updateSla'])->name('internal.admin.sla.update');
        Route::get('audit-log', [AdminController::class, 'audit'])->name('internal.admin.audit');
        Route::get('audit-logs', [AdminController::class, 'audit'])->name('internal.admin.audit.logs');
    });

    Route::prefix('petugas')->middleware(EnsureRole::class.':'.RoleSlug::PETUGAS_LAPANGAN)->controller(PetugasController::class)->group(function (): void {
        Route::get('tugas', 'index')->name('internal.petugas.tasks');
        Route::get('tugas/{report}', 'show')->name('internal.petugas.task.show');
        Route::patch('tugas/{report}/status', 'status')->name('internal.petugas.task.status');
    });

    Route::middleware(EnsureRole::class.':'.implode(',', [RoleSlug::ADMIN_DINAS, RoleSlug::OPERATOR_PUSAT, RoleSlug::BPBD_DAMKAR]))->group(function (): void {
        Route::get('informasi-asap', [SmokeAdvisoryController::class, 'index'])->name('internal.smoke-advisories.index');
        Route::get('informasi-asap/tambah', [SmokeAdvisoryController::class, 'create'])->name('internal.smoke-advisories.create');
        Route::post('informasi-asap', [SmokeAdvisoryController::class, 'store'])->name('internal.smoke-advisories.store');
        Route::get('informasi-asap/{smokeAdvisory}/ubah', [SmokeAdvisoryController::class, 'edit'])->name('internal.smoke-advisories.edit');
        Route::put('informasi-asap/{smokeAdvisory}', [SmokeAdvisoryController::class, 'update'])->name('internal.smoke-advisories.update');
        Route::patch('informasi-asap/{smokeAdvisory}/arsipkan', [SmokeAdvisoryController::class, 'archive'])->name('internal.smoke-advisories.archive');
    });

    Route::controller(OperationalReportController::class)->middleware(EnsureRole::class.':'.implode(',', [RoleSlug::ADMIN_DINAS, RoleSlug::OPERATOR_PUSAT]))->prefix('operasional/laporan')->group(function (): void {
        Route::get('/', 'index')->name('internal.operational-reports.index');
        Route::get('{report}', 'show')->name('internal.operational-reports.show');
        Route::post('{report}/verifikasi', 'verify')->name('internal.operational-reports.verify');
        Route::patch('{report}/prioritas', 'priority')->name('internal.operational-reports.priority');
        Route::post('{report}/penugasan', 'assign')->name('internal.operational-reports.assign');
        Route::patch('{report}/status', 'status')->name('internal.operational-reports.status');
        Route::post('{report}/bukti', 'evidence')->name('internal.operational-reports.evidence');
        Route::post('{report}/bukti/teruskan-polri', 'forwardEvidence')->name('internal.operational-reports.forward-evidence');
    });

    Route::controller(LeadershipDashboardController::class)->prefix('pimpinan')->group(function (): void {
        Route::get('dashboard', 'dashboard')->name('internal.leadership.dashboard');
        Route::get('dashboard/export.csv', 'export')->name('internal.leadership.export');
        Route::get('peta-sebaran', 'map')->name('internal.leadership.map');
        Route::get('eskalasi', 'escalations')->name('internal.leadership.escalations');
    });

    Route::get('reports/{report}/evidence/{evidence}', function (Report $report, ReportEvidence $evidence, EvidenceStorageService $storage) {
        abort_unless($evidence->report_id === $report->id, 404);
        request()->user()->can('viewEvidence', $report) || abort(403);
        $file = $storage->download($evidence);
        return response($file['contents'], 200, ['Content-Type' => $file['mime'], 'Content-Disposition' => 'attachment; filename="'.$file['filename'].'"', 'X-Content-Type-Options' => 'nosniff']);
    })->name('internal.reports.evidence.download');

});