<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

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
            ['role' => 'admin_dinas', 'name' => 'Admin ASAP', 'email' => 'admin.asap@example.test', 'agency' => 'Dinas Kehutanan Provinsi Jawa Timur', 'position' => 'Administrator Sistem'],
            ['role' => 'pimpinan', 'name' => 'Pimpinan Dinas', 'email' => 'pimpinan.asap@example.test', 'agency' => 'Dinas Kehutanan Provinsi Jawa Timur', 'position' => 'Pimpinan'],
            ['role' => 'operator_pusat', 'name' => 'Operator Pusat', 'email' => 'operator.asap@example.test', 'agency' => 'Dinas Kehutanan Provinsi Jawa Timur', 'position' => 'Operator Pusat'],
            ['role' => 'petugas_lapangan', 'name' => 'Petugas Lapangan', 'email' => 'petugas.asap@example.test', 'agency' => 'Dinas Kehutanan Provinsi Jawa Timur', 'position' => 'Petugas Lapangan'],
            ['role' => 'mitra_bnpb', 'name' => 'Mitra BNPB', 'email' => 'mitra.bnpb@example.test', 'agency' => 'BNPB', 'position' => 'Koordinator Mitra'],
            ['role' => 'mitra_polri', 'name' => 'Mitra POLRI', 'email' => 'mitra.polri@example.test', 'agency' => 'POLRI', 'position' => 'Koordinator Mitra'],
            ['role' => 'mitra_bpbd_damkar', 'name' => 'Mitra BPBD Damkar', 'email' => 'mitra.bpbd@example.test', 'agency' => 'BPBD/Dinas Pemadam Kebakaran', 'position' => 'Koordinator Mitra'],
        ];

        foreach ($users as $user) {
            $roleId = DB::table('roles')->where('slug', $user['role'])->value('id');
            DB::table('users')->updateOrInsert(
                ['email' => $user['email']],
                [
                    'role_id' => $roleId,
                    'name' => $user['name'],
                    'password' => Hash::make('ASAP-ChangeMe-2026!'),
                    'agency_name' => $user['agency'],
                    'position' => $user['position'],
                    'is_active' => true,
                    'updated_at' => $now,
                    'created_at' => $now,
                ]
            );
        }
    }
}