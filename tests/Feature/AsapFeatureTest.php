<?php

namespace Tests\Feature;

use App\Models\AuditLog;
use App\Models\Escalation;
use App\Models\EscalationRule;
use App\Models\Report;
use App\Models\Role;
use App\Models\User;
use App\Services\EvidenceStorageService;
use App\Services\EscalationService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Tests\TestCase;

class AsapFeatureTest extends TestCase
{
    use RefreshDatabase;

    private function user(string $role = 'operator_pusat'): User
    {
        $roleModel = Role::create(['name' => Str::headline($role), 'slug' => $role]);

        return User::create([
            'role_id' => $roleModel->id,
            'name' => 'Pengguna Uji',
            'email' => $role.'@test.local',
            'password' => 'password',
            'is_active' => true,
        ]);
    }

    private function report(array $overrides = []): Report
    {
        return Report::create(array_merge([
            'ticket_code' => 'LAP-TEST-'.Str::upper(Str::random(6)),
            'report_type' => 'asap',
            'urgency_level' => 'tinggi',
            'priority_level' => 'tinggi',
            'latitude' => -7.25,
            'longitude' => 112.75,
            'occurred_at' => now()->subMinutes(45),
            'reported_at' => now()->subMinutes(45),
            'handling_status' => 'baru',
            'is_anonymous' => true,
        ], $overrides));
    }

    /** @test */
    public function masyarakat_dapat_mengirim_laporan_dan_menerima_tiket(): void
    {
        $response = $this->postJson(route('public.reports.store'), [
            'report_type' => 'asap', 'urgency_level' => 'tinggi',
            'latitude' => -7.25, 'longitude' => 112.75,
            'occurred_at' => now()->subMinute()->toDateTimeString(),
            'is_anonymous' => true, 'description' => 'Asap tebal dari arah utara.',
        ]);

        $response->assertCreated()->assertJsonStructure(['message', 'ticket_code', 'status']);
        $this->assertDatabaseHas('reports', ['handling_status' => 'baru', 'report_type' => 'asap']);
        $this->assertDatabaseHas('audit_logs', ['action' => 'terima_laporan_publik']);
    }

    /** @test */
    public function rbac_menolak_pengguna_tidak_berwenang(): void
    {
        $report = $this->report();
        $mitra = $this->user('mitra_bnpb');

        $this->actingAs($mitra)->get(route('internal.operational-reports.show', $report))
            ->assertForbidden();
        $this->assertGuest()->get(route('internal.operational-reports.index'))->assertRedirect();
    }

    /** @test */
    public function petugas_dapat_memverifikasi_dan_operator_dapat_menugaskan_laporan(): void
    {
        $petugas = $this->user('petugas_lapangan');
        $report = $this->report();

        $this->actingAs($petugas)->post(route('internal.operational-reports.verify', $report), [
            'latitude' => $report->latitude, 'longitude' => $report->longitude,
            'occurred_at' => $report->occurred_at->toDateTimeString(),
            'urgency_level' => 'tinggi', 'field_notes' => 'Titik terkonfirmasi di lapangan.',
        ])->assertRedirect();
        $this->assertDatabaseHas('reports', ['id' => $report->id, 'handling_status' => 'diverifikasi']);

        $operator = $this->user('operator_pusat');
        $this->actingAs($operator)->post(route('internal.operational-reports.assign', $report), [
            'agency_name' => 'Dinas Pemadam Kebakaran/BPBD', 'unit_name' => 'Regu 1',
        ])->assertRedirect();
        $this->assertDatabaseHas('report_assignments', ['report_id' => $report->id, 'agency_name' => 'Dinas Pemadam Kebakaran/BPBD']);
    }

    /** @test */
    public function laporan_terlambat_dieskalasikan_otomatis_satu_kali_per_aturan(): void
    {
        $rule = EscalationRule::create(['priority_level' => 'tinggi', 'response_time_minutes' => 30, 'target_role_slug' => 'operator_pusat', 'is_active' => true]);
        $report = $this->report(['reported_at' => now()->subHour()]);

        $this->assertSame(1, app(EscalationService::class)->escalateOverdue());
        $this->assertSame(0, app(EscalationService::class)->escalateOverdue());
        $this->assertDatabaseHas('escalations', ['report_id' => $report->id, 'escalation_rule_id' => $rule->id, 'status' => 'terpicu']);
        $this->assertDatabaseHas('audit_logs', ['action' => 'eskalasi_otomatis']);
    }

    /** @test */
    public function bukti_disimpan_terenkripsi_dan_aksesnya_dicatat(): void
    {
        Storage::fake('private');
        $report = $this->report();
        $operator = $this->user('operator_pusat');
        $this->actingAs($operator);

        $evidence = app(EvidenceStorageService::class)->store($report, UploadedFile::fake()->image('api.jpg'));

        $this->assertSame('Laravel Crypt (AES-256-CBC)', $evidence->encryption_algorithm);
        $this->assertTrue($evidence->metadata['encrypted']);
        Storage::disk('private')->assertExists($evidence->file_path);
        $this->assertNotSame('api.jpg', Storage::disk('private')->get($evidence->file_path));

        app(EvidenceStorageService::class)->download($evidence);
        $this->assertDatabaseHas('audit_logs', ['action' => 'lihat_unduh_bukti_sensitif', 'accessed_evidence' => true]);
    }

    /** @test */
    public function aksi_operasional_menghasilkan_audit_log(): void
    {
        $operator = $this->user('operator_pusat');
        $report = $this->report(['handling_status' => 'diverifikasi']);

        $this->actingAs($operator)->patch(route('internal.operational-reports.status', $report), [
            'handling_status' => 'ditugaskan', 'handling_note' => 'Unit menerima koordinasi.',
        ])->assertRedirect();

        $this->assertDatabaseHas('audit_logs', ['action' => 'ubah_status', 'user_id' => $operator->id, 'auditable_id' => $report->id]);
        $this->assertInstanceOf(AuditLog::class, AuditLog::where('action', 'ubah_status')->first());
    }
}