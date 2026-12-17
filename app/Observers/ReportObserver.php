<?php

namespace App\Observers;

use App\Models\Report;
use App\Services\AuditLogService;

class ReportObserver
{
    public function created(Report $report): void
    {
        app(AuditLogService::class)->record('buat_laporan', $report, [], [], $report->getAttributes(), true);
    }

    public function updated(Report $report): void
    {
        $changes = $report->getChanges();
        $actions = [];
        if (array_key_exists('priority_level', $changes)) $actions[] = 'ubah_prioritas';
        if (array_key_exists('assigned_to_user_id', $changes)) $actions[] = 'penugasan';
        if (array_key_exists('handling_status', $changes)) $actions[] = 'ubah_status';
        if (array_key_exists('is_suspected_arson', $changes)) $actions[] = 'verifikasi';
        if (array_key_exists('arson_notes', $changes)) $actions[] = 'kelola_info_dugaan_pembakaran';
        foreach ($actions as $action) {
            app(AuditLogService::class)->record($action, $report, [], $report->getOriginal(), $changes, true);
        }
    }
}