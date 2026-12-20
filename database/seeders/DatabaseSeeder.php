<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\User;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        $this->call(AdministrativeRegionSeeder::class);

        $roles = [
            ['name' => 'Administrator Dinas Kehutanan', 'slug' => 'admin_dinas', 'description' => 'Administrator sistem Dinas Kehutanan Provinsi Jawa Timur.'],
            ['name' => 'Pimpinan', 'slug' => 'pimpinan', 'description' => 'Pemantauan dan pengambilan keputusan pimpinan.'],
            ['name' => 'Operator Pusat', 'slug' => 'operator_pusat', 'description' => 'Verifikasi laporan dan koordinasi penanganan.'],
            ['name' => 'Petugas Lapangan', 'slug' => 'petugas_lapangan', 'description' => 'Pelaksana verifikasi dan penanganan di lapangan.'],
            ['name' => 'Mitra BNPB', 'slug' => 'mitra_bnpb', 'description' => 'Akun koordinasi mitra BNPB.'],
            ['name' => 'Mitra POLRI', 'slug' => 'mitra_polri', 'description' => 'Akun koordinasi mitra POLRI.'],
            ['name' => 'Mitra BPBD/Damkar', 'slug' => 'mitra_bpbd_damkar', 'description' => 'Akun koordinasi BPBD atau pemadam kebakaran.'],
        ];

        foreach ($roles as $role) {
            DB::table('roles')->updateOrInsert(
                ['slug' => $role['slug']],
                [...$role, 'updated_at' => $now, 'created_at' => $now]
            );
        }

        $regions = [
            ['code' => 'ARJUNO', 'name' => 'Gunung Arjuno', 'region_type' => 'gunung', 'regency_city' => 'Pasuruan/Malang/Mojokerto/Batu', 'reference_latitude' => -7.7628, 'reference_longitude' => 112.5890, 'elevation_m' => 3339],
            ['code' => 'SEMERU', 'name' => 'Gunung Semeru', 'region_type' => 'gunung', 'regency_city' => 'Lumajang/Malang', 'reference_latitude' => -8.1080, 'reference_longitude' => 112.9220, 'elevation_m' => 3676],
            ['code' => 'BTS', 'name' => 'Bromo Tengger Semeru (BTS)', 'region_type' => 'taman_nasional', 'regency_city' => 'Probolinggo/Pasuruan/Malang/Lumajang', 'reference_latitude' => -7.9425, 'reference_longitude' => 112.9530, 'elevation_m' => 2329],
            ['code' => 'LAWU', 'name' => 'Gunung Lawu', 'region_type' => 'gunung', 'regency_city' => 'Magetan/Ngawi', 'reference_latitude' => -7.6280, 'reference_longitude' => 111.1920, 'elevation_m' => 3265],
            ['code' => 'BALURAN', 'name' => 'Taman Nasional Baluran', 'region_type' => 'taman_nasional', 'regency_city' => 'Situbondo/Banyuwangi', 'reference_latitude' => -7.8470, 'reference_longitude' => 114.3900, 'elevation_m' => 1247],
            ['code' => 'BOJONEGORO_TUBAN', 'name' => 'Kawasan Hutan Bojonegoro/Tuban', 'region_type' => 'kawasan_hutan', 'regency_city' => 'Bojonegoro/Tuban', 'reference_latitude' => -6.9500, 'reference_longitude' => 111.8500, 'elevation_m' => null],
        ];

        foreach ($regions as $region) {
            DB::table('regions')->updateOrInsert(
                ['code' => $region['code']],
                [...$region, 'province' => 'Jawa Timur', 'is_active' => true, 'updated_at' => $now, 'created_at' => $now]
            );
        }

        $rules = [
            ['priority_level' => 'rendah', 'response_time_minutes' => 1440],
            ['priority_level' => 'sedang', 'response_time_minutes' => 120],
            ['priority_level' => 'tinggi', 'response_time_minutes' => 30],
            ['priority_level' => 'kritis', 'response_time_minutes' => 15],
        ];

        foreach ($rules as $rule) {
            DB::table('escalation_rules')->updateOrInsert(
                ['priority_level' => $rule['priority_level'], 'target_agency_name' => null],
                [...$rule, 'target_role_slug' => 'operator_pusat', 'is_active' => true, 'updated_at' => $now, 'created_at' => $now]
            );
        }

        $users = [
            ['role' => 'admin_dinas', 'username' => 'admin', 'name' => 'Admin ASAP', 'email' => 'admin.asap@example.test', 'agency' => 'Dinas Kehutanan Provinsi Jawa Timur', 'position' => 'Administrator Dinas Kehutanan'],
            ['role' => 'pimpinan', 'username' => 'pimpinan', 'name' => 'Pimpinan Dinas', 'email' => 'pimpinan.asap@example.test', 'agency' => 'Dinas Kehutanan Provinsi Jawa Timur', 'position' => 'Pimpinan'],
            ['role' => 'operator_pusat', 'username' => 'operator', 'name' => 'Operator Pusat', 'email' => 'operator.asap@example.test', 'agency' => 'Dinas Kehutanan Provinsi Jawa Timur', 'position' => 'Operator Pusat'],
            ['role' => 'petugas_lapangan', 'username' => 'petugas', 'name' => 'Petugas Lapangan', 'email' => 'petugas.asap@example.test', 'agency' => 'Dinas Kehutanan Provinsi Jawa Timur', 'position' => 'Petugas Lapangan'],
            ['role' => 'mitra_bnpb', 'username' => 'bnpb', 'name' => 'Mitra BNPB', 'email' => 'mitra.bnpb@example.test', 'agency' => 'BNPB', 'position' => 'Koordinator Mitra'],
            ['role' => 'mitra_polri', 'username' => 'polri', 'name' => 'Mitra POLRI', 'email' => 'mitra.polri@example.test', 'agency' => 'POLRI', 'position' => 'Koordinator Mitra'],
            ['role' => 'mitra_bpbd_damkar', 'username' => 'bpbd', 'name' => 'Mitra BPBD Damkar', 'email' => 'mitra.bpbd@example.test', 'agency' => 'BPBD/Dinas Pemadam Kebakaran', 'position' => 'Koordinator Mitra'],
        ];

        foreach ($users as $user) {
            $roleId = DB::table('roles')->where('slug', $user['role'])->value('id');
            User::updateOrCreate(
                ['email' => $user['email']],
                [
                    'role_id' => $roleId,
                    'name' => $user['name'],
                    'username' => $user['username'],
                    // User::$casts hashes this plaintext value exactly once.
                    'password' => '123',
                    'agency_name' => $user['agency'],
                    'position' => $user['position'],
                    'is_active' => true,
                    'updated_at' => $now,
                    'created_at' => $now,
                ]
            );
        }

        foreach ([
            ['name' => 'SLA Rendah', 'priority_level' => 'rendah', 'response_time_minutes' => 1440, 'escalation_after_minutes' => 1440, 'target_role_slug' => 'operator_pusat'],
            ['name' => 'SLA Sedang', 'priority_level' => 'sedang', 'response_time_minutes' => 120, 'escalation_after_minutes' => 120, 'target_role_slug' => 'operator_pusat'],
            ['name' => 'SLA Tinggi', 'priority_level' => 'tinggi', 'response_time_minutes' => 30, 'escalation_after_minutes' => 30, 'target_role_slug' => 'operator_pusat'],
            ['name' => 'SLA Kritis', 'priority_level' => 'kritis', 'response_time_minutes' => 15, 'escalation_after_minutes' => 15, 'target_role_slug' => 'operator_pusat'],
        ] as $sla) {
            DB::table('sla_rules')->updateOrInsert(['priority_level' => $sla['priority_level']], [...$sla, 'is_active' => true, 'updated_at' => $now, 'created_at' => $now]);
        }

        $operatorId = DB::table('users')->where('email', 'operator.asap@example.test')->value('id');
        $petugasId = DB::table('users')->where('email', 'petugas.asap@example.test')->value('id');
        foreach ([
            ['ticket_code' => 'ASAP-JATIM-ARJUNO-001', 'region' => 'ARJUNO', 'type' => 'titik_api', 'urgency' => 'tinggi', 'priority' => 'tinggi', 'lat' => -7.7628, 'lng' => 112.5890, 'status' => 'ditugaskan', 'description' => 'Asap tebal terlihat dari jalur pendakian Gunung Arjuno.'],
            ['ticket_code' => 'ASAP-JATIM-SEMERU-002', 'region' => 'SEMERU', 'type' => 'dugaan_pembakaran', 'urgency' => 'kritis', 'priority' => 'kritis', 'lat' => -8.1080, 'lng' => 112.9220, 'status' => 'baru', 'description' => 'Titik api dan asap dekat kawasan rawan Semeru.'],
            ['ticket_code' => 'ASAP-JATIM-BALURAN-003', 'region' => 'BALURAN', 'type' => 'asap', 'urgency' => 'sedang', 'priority' => 'sedang', 'lat' => -7.8470, 'lng' => 114.3900, 'status' => 'dalam_penanganan', 'description' => 'Asap menyelimuti tepi kawasan hutan Baluran.'],
        ] as $dummy) {
            $regionId = DB::table('regions')->where('code', $dummy['region'])->value('id');
            DB::table('reports')->updateOrInsert(['ticket_code' => $dummy['ticket_code']], ['region_id' => $regionId, 'assigned_to_user_id' => $dummy['status'] === 'baru' ? null : $petugasId, 'report_type' => $dummy['type'], 'urgency_level' => $dummy['urgency'], 'priority_level' => $dummy['priority'], 'latitude' => $dummy['lat'], 'longitude' => $dummy['lng'], 'occurred_at' => $now->copy()->subHours(3), 'reported_at' => $now->copy()->subHours(2), 'handling_status' => $dummy['status'], 'description' => $dummy['description'], 'is_anonymous' => true, 'is_suspected_arson' => $dummy['type'] === 'dugaan_pembakaran', 'updated_at' => $now, 'created_at' => $now]);
        }
    }
}