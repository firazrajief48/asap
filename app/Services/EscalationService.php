<?php

namespace App\Services;

use App\Models\Escalation;
use App\Models\EscalationRule;
use App\Models\Report;
use Illuminate\Support\Facades\DB;

class EscalationService
{
    public function escalateOverdue(): int
    {
        $created = 0;

        EscalationRule::query()->active()->whereIn('priority_level', ['tinggi', 'kritis'])->each(function (EscalationRule $rule) use (&$created): void {
            Report::query()->where('priority_level', $rule->priority_level)
                ->where('handling_status', '!=', 'selesai')
                ->where('handling_status', '!=', 'ditolak')
                ->where('reported_at', '<=', now()->subMinutes($rule->response_time_minutes))
                ->whereDoesntHave('escalations', fn ($query) => $query->where('escalation_rule_id', $rule->id))
                ->each(function (Report $report) use ($rule, &$created): void {
                    DB::transaction(function () use ($report, $rule, &$created): void {
                        $triggeredAt = now();
                        $escalation = Escalation::create([
                            'report_id' => $report->id,
                            'escalation_rule_id' => $rule->id,
                            'target_agency_name' => $rule->target_agency_name,
                            'target_role_slug' => $rule->target_role_slug,
                            'status' => 'terpicu',
                            'due_at' => $report->reported_at->copy()->addMinutes($rule->response_time_minutes),
                            'triggered_at' => $triggeredAt,
                            'reason' => "Melewati batas respons {$rule->response_time_minutes} menit untuk prioritas {$report->priority_level}.",
                        ]);

                        app(AuditLogService::class)->record(
                            'eskalasi_otomatis', $escalation,
                            ['report_id' => $report->id, 'ticket_code' => $report->ticket_code, 'rule_id' => $rule->id],
                            [],
                            ['status' => 'terpicu', 'due_at' => $escalation->due_at?->toIso8601String()],
                            false
                        );
                        $created++;
                    });
                });
        });

        return $created;
    }
}