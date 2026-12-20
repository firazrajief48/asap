<?php

namespace Tests\Feature;

use App\Models\Report;
use App\Models\ReportAssignment;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Http\Middleware\ValidateCsrfToken;
use Illuminate\Support\Str;
use Tests\TestCase;

class MitraAccessTest extends TestCase
{
    use RefreshDatabase;

    private function user(string $slug): User
    {
        $role = Role::create(['name' => Str::headline($slug), 'slug' => $slug]);
        return User::create(['role_id' => $role->id, 'name' => $slug, 'email' => $slug.'@test.local', 'password' => 'password', 'is_active' => true]);
    }

    private function report(string $type = 'asap'): Report
    {
        return Report::create(['ticket_code' => 'T-'.Str::random(8), 'report_type' => $type, 'urgency_level' => 'tinggi', 'priority_level' => 'tinggi', 'latitude' => -7.2, 'longitude' => 112.7, 'occurred_at' => now()->subHour(), 'handling_status' => 'ditugaskan', 'is_anonymous' => true]);
    }

    public function test_cross_role_endpoints_are_forbidden(): void
    {
        $petugas = $this->user('petugas_lapangan');
        $this->actingAs($petugas)->get('/admin/audit-logs')->assertForbidden();

        $polri = $this->user('mitra_polri');
        $nonArson = $this->report('asap');
        $this->actingAs($polri)->get(route('internal.mitra.polri.report', $nonArson))->assertForbidden();

        $pimpinan = $this->user('pimpinan');
        $report = $this->report();
        $this->withoutMiddleware(ValidateCsrfToken::class);
        $this->actingAs($pimpinan)->post(route('internal.operational-reports.verify', $report), [])->assertForbidden();
        $this->actingAs($pimpinan)->post(route('internal.operational-reports.assign', $report), [])->assertForbidden();
    }

    public function test_polri_only_sees_arson_reports_forwarded_to_polri(): void
    {
        $polri = $this->user('mitra_polri');
        $arson = $this->report('dugaan_pembakaran');
        ReportAssignment::create(['report_id' => $arson->id, 'agency_name' => 'POLRI', 'assignment_status' => 'ditugaskan', 'assigned_at' => now()]);
        $ordinary = $this->report('titik_api');
        $response = $this->actingAs($polri)->get(route('internal.mitra.polri.burning'));
        $response->assertOk()->assertSee($arson->ticket_code)->assertDontSee($ordinary->ticket_code);
    }
}