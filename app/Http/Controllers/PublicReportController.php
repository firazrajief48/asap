<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePublicReportRequest;
use App\Models\Report;
use App\Services\AuditLogService;
use App\Services\EvidenceStorageService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PublicReportController
{
    public function store(StorePublicReportRequest $request, EvidenceStorageService $evidence, AuditLogService $audit): JsonResponse
    {
        $data = $request->validated();
        $latitude = $data['latitude'] ?? null;
        $longitude = $data['longitude'] ?? null;
        $fingerprint = hash('sha256', implode('|', [
            $request->ip(), $data['report_type'], $latitude ?? '', $longitude ?? '', $data['occurred_at'],
        ]));
        abort_if(Cache::has('public-report:'.$fingerprint), 429, 'Laporan serupa baru saja diterima. Silakan tunggu sebelum mengirim ulang.');

        $duplicate = $latitude !== null && $longitude !== null
            && Report::query()
                ->where('report_type', $data['report_type'])
                ->whereBetween('reported_at', [now()->subMinutes(10), now()])
                ->whereBetween('latitude', [(float) $latitude - 0.001, (float) $latitude + 0.001])
                ->whereBetween('longitude', [(float) $longitude - 0.001, (float) $longitude + 0.001])
                ->exists();
        abort_if($duplicate, 422, 'Laporan serupa di sekitar titik tersebut sudah diterima dalam 10 menit terakhir.');

        $report = DB::transaction(function () use ($request, $data, $evidence, $audit): Report {
            $anonymous = (bool) $data['is_anonymous'];
            $report = Report::create([
                'ticket_code' => $this->ticketCode(),
                'region_id' => $data['region_id'] ?? null,
                'village_id' => $data['village_id'] ?? null,
                'reporter_user_id' => $request->user()?->id,
                'report_type' => $data['report_type'],
                'urgency_level' => $data['urgency_level'],
                'priority_level' => $data['urgency_level'],
                'latitude' => $latitude,
                'longitude' => $longitude,
                'location_accuracy_m' => $data['location_accuracy_m'] ?? null,
                'location_source' => 'public_form',
                'address_note' => $data['address_note'] ?? null,
                'occurred_at' => $data['occurred_at'],
                'handling_status' => 'baru',
                'description' => $data['description'] ?? null,
                'is_anonymous' => $anonymous,
                'reporter_name' => $anonymous ? null : ($data['reporter_name'] ?? null),
                'reporter_email' => $anonymous ? null : ($data['reporter_email'] ?? null),
                'reporter_phone' => $anonymous ? null : ($data['reporter_phone'] ?? null),
                'identity_consent_at' => $anonymous ? null : now(),
                'privacy_notice_version' => $anonymous ? null : '1.0',
                'identity_expires_at' => $anonymous ? null : now()->addYear(),
                'is_suspected_arson' => $data['is_suspected_arson'] ?? $data['report_type'] === 'dugaan_pembakaran',
                'arson_notes' => $data['arson_notes'] ?? null,
            ]);
            $report->statusLogs()->create(['new_status' => 'baru', 'changed_at' => now()]);
            $files = array_merge(
                $request->file('evidences', []),
                $request->file('photos', []),
                $request->hasFile('photo') ? [$request->file('photo')] : [],
            );
            foreach ($files as $file) {
                $evidence->store($report, $file);
            }
            $audit->record('terima_laporan_publik', $report, [
                'anonymous' => $anonymous,
                'evidence_count' => count($files),
                'has_location' => $latitude !== null && $longitude !== null,
            ], [], [], true);
            return $report;
        });

        Cache::put('public-report:'.$fingerprint, true, now()->addMinutes(10));
        return response()->json(['message' => 'Laporan berhasil diterima.', 'ticket_code' => $report->ticket_code, 'status' => $report->handling_status], 201);
    }

    public function status(string $ticketCode): JsonResponse
    {
        $report = Report::query()->with(['region:id,name,code', 'statusLogs' => fn ($query) => $query->latest('changed_at')])->where('ticket_code', $ticketCode)->firstOrFail();
        return response()->json(['ticket_code' => $report->ticket_code, 'status' => $report->handling_status, 'status_label' => $report->status_label, 'report_type' => $report->report_type, 'urgency_level' => $report->urgency_level, 'reported_at' => $report->reported_at, 'region' => $report->region?->only(['id', 'code', 'name']), 'history' => $report->statusLogs->map(fn ($log) => ['status' => $log->new_status, 'status_label' => $log->new_status_label, 'changed_at' => $log->changed_at])]);
    }

    public function mine(Request $request): JsonResponse
    {
        $reports = $request->user()->reportedReports()->latest('reported_at')->paginate(20);
        return response()->json($reports->through(fn (Report $report) => ['ticket_code' => $report->ticket_code, 'status' => $report->handling_status, 'status_label' => $report->status_label, 'report_type' => $report->report_type, 'reported_at' => $report->reported_at]));
    }

    private function ticketCode(): string
    {
        do {
            $code = 'LAP-'.now()->format('ymd').'-'.Str::upper(Str::random(6));
        } while (Report::where('ticket_code', $code)->exists());
        return $code;
    }
}