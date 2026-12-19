<?php

namespace Database\Seeders;

use App\Models\District;
use App\Models\Regency;
use App\Models\Village;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class AdministrativeRegionSeeder extends Seeder
{
    public function run(): void
    {
        $path = database_path('data/jawa-timur.json');
        if (! is_file($path)) {
            throw new RuntimeException("Dataset wilayah tidak ditemukan: {$path}");
        }

        $dataset = json_decode((string) file_get_contents($path), true, 512, JSON_THROW_ON_ERROR);
        $regencies = $dataset['regencies'] ?? [];
        if (($dataset['province']['code'] ?? null) !== '35' || count($regencies) !== 38) {
            throw new RuntimeException('Dataset Jawa Timur tidak valid: harus memuat tepat 38 Kabupaten/Kota.');
        }

        DB::transaction(function () use ($regencies): void {
            // Bersihkan kode lama/sampel yang tidak lagi ada di dataset resmi
            // sebelum mengimpor kode administrasi canonical tanpa titik.
            Regency::query()
                ->where('province', 'Jawa Timur')
                ->whereNotIn('code', array_column($regencies, 'code'))
                ->delete();

            foreach ($regencies as $data) {
                $isCity = str_starts_with(strtolower($data['name']), 'kota ');
                $regency = Regency::query()->updateOrCreate(
                    ['code' => $data['code']],
                    ['name' => $this->prefixedName($data['name'], $isCity), 'type' => $isCity ? 'kota' : 'kabupaten', 'province' => 'Jawa Timur'],
                );
                foreach ($data['districts'] as $districtData) {
                    $district = District::query()->updateOrCreate(['code' => $districtData['code']], ['regency_id' => $regency->id, 'name' => $districtData['name']]);
                    foreach ($districtData['villages'] as $villageData) {
                        Village::query()->updateOrCreate(['code' => $villageData['code']], ['district_id' => $district->id, 'name' => $villageData['name'], 'type' => $villageData['type']]);
                    }
                }
            }
        });
    }

    private function prefixedName(string $name, bool $isCity): string
    {
        $name = preg_replace('/^(Kabupaten|Kab\.?|Kota)\s+/i', '', trim($name));
        return ($isCity ? 'Kota ' : 'Kab. ').trim($name);
    }
}