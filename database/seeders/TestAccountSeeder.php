<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TestAccountSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();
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

        $accounts = [
            ['role' => 'admin_dinas', 'username' => 'admin', 'name' => 'Administrator Dinas Kehutanan', 'email' => 'admin.asap@example.test', 'agency' => 'Dinas Kehutanan Provinsi Jawa Timur', 'position' => 'Administrator Dinas Kehutanan'],
            ['role' => 'pimpinan', 'username' => 'pimpinan', 'name' => 'Pimpinan', 'email' => 'pimpinan.asap@example.test', 'agency' => 'Dinas Kehutanan Provinsi Jawa Timur', 'position' => 'Pimpinan'],
            ['role' => 'operator_pusat', 'username' => 'operator', 'name' => 'Operator Pusat', 'email' => 'operator.asap@example.test', 'agency' => 'Dinas Kehutanan Provinsi Jawa Timur', 'position' => 'Operator Pusat'],
            ['role' => 'petugas_lapangan', 'username' => 'petugas', 'name' => 'Petugas Lapangan', 'email' => 'petugas.asap@example.test', 'agency' => 'Dinas Kehutanan Provinsi Jawa Timur', 'position' => 'Petugas Lapangan'],
            ['role' => 'mitra_bnpb', 'username' => 'bnpb', 'name' => 'Mitra BNPB', 'email' => 'mitra.bnpb@example.test', 'agency' => 'BNPB', 'position' => 'Koordinator Mitra'],
            ['role' => 'mitra_polri', 'username' => 'polri', 'name' => 'Mitra POLRI', 'email' => 'mitra.polri@example.test', 'agency' => 'POLRI', 'position' => 'Koordinator Mitra'],
            ['role' => 'mitra_bpbd_damkar', 'username' => 'bpbd', 'name' => 'Mitra BPBD/Damkar', 'email' => 'mitra.bpbd@example.test', 'agency' => 'BPBD/Dinas Pemadam Kebakaran', 'position' => 'Koordinator Mitra'],
        ];

        foreach ($accounts as $account) {
            $roleId = DB::table('roles')->where('slug', $account['role'])->value('id');
            $user = User::query()
                ->where('username', $account['username'])
                ->orWhere('email', $account['email'])
                ->first();

            $attributes = [
                    'role_id' => $roleId,
                    'name' => $account['name'],
                    'username' => $account['username'],
                    'email' => $account['email'],
                    // User::$casts hashes this plaintext exactly once; do not Hash::make here.
                    'password' => '123',
                    'agency_name' => $account['agency'],
                    'position' => $account['position'],
                    'is_active' => true,
                    'updated_at' => $now,
                ];

            if ($user) {
                $user->fill($attributes)->save();
            } else {
                User::create($attributes + ['created_at' => $now]);
            }
        }
    }
}