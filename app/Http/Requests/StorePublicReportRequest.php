<?php

namespace App\Http\Requests;

use App\Models\Region;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StorePublicReportRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'regency_id' => $this->input('regency_id', $this->input('kabupaten_kota', $this->input('kabupaten_id'))),
            'district_id' => $this->input('district_id', $this->input('kecamatan', $this->input('kecamatan_id'))),
            'village_id' => $this->input('village_id', $this->input('desa', $this->input('desa_id'))),
        ]);

        $this->merge([
            'is_anonymous' => $this->boolean('is_anonymous', true),
            'is_suspected_arson' => $this->boolean('is_suspected_arson'),
        ]);
    }

    public function rules(): array
    {
        return [
            'report_type' => ['required', Rule::in(['titik_api', 'asap', 'dugaan_pembakaran'])],
            'urgency_level' => ['required', Rule::in(['rendah', 'sedang', 'tinggi', 'kritis'])],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'region_id' => [
                'nullable',
                'integer',
                Rule::exists('regions', 'id')->where(fn ($query) => $query->where('is_active', true)),
            ],
            'regency_id' => ['nullable', 'integer', Rule::exists('regencies', 'id'), 'required_with:district_id'],
            'district_id' => [
                'nullable', 'integer', 'required_with:village_id',
                Rule::exists('districts', 'id')->where(fn ($query) => $query
                    ->when($this->input('regency_id'), fn ($query, $id) => $query->where('regency_id', $id))),
            ],
            'village_id' => [
                'nullable', 'integer',
                Rule::exists('villages', 'id')->where(fn ($query) => $query
                    ->when($this->input('district_id'), fn ($query, $id) => $query->where('district_id', $id))),
            ],
            'occurred_at' => ['required', 'date', 'before_or_equal:now'],
            'location_accuracy_m' => ['nullable', 'numeric', 'min:0', 'max:100000'],
            'address_note' => ['nullable', 'string', 'max:1000'],
            'description' => ['nullable', 'string', 'max:5000'],
            'is_anonymous' => ['required', 'boolean'],
            'reporter_name' => ['nullable', 'string', 'max:150', 'required_if:is_anonymous,false'],
            'reporter_email' => ['nullable', 'email:rfc', 'max:150', 'required_if:is_anonymous,false'],
            'reporter_phone' => ['nullable', 'string', 'max:30', 'regex:/^[0-9+() .-]+$/'],
            'identity_consent' => ['required_if:is_anonymous,false', 'accepted'],
            'is_suspected_arson' => ['boolean'],
            'arson_notes' => ['nullable', 'string', 'max:2000', 'required_if:report_type,dugaan_pembakaran'],
            'evidences' => ['nullable', 'array', 'max:5'],
            'evidences.*' => ['file', 'max:10240', 'mimes:jpg,jpeg,png,webp'],
            'photos' => ['nullable', 'array', 'max:5'],
            'photos.*' => ['file', 'max:10240', 'mimes:jpg,jpeg,png,webp'],
            'photo' => ['nullable', 'file', 'max:10240', 'mimes:jpg,jpeg,png,webp'],
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator): void {
            $files = array_merge(
                $this->file('evidences', []),
                $this->file('photos', []),
                $this->file('photo') ? [$this->file('photo')] : [],
            );
            if (count($files) > 5) {
                $validator->errors()->add('evidences', 'Maksimal 5 foto bukti dapat diunggah.');
            }

            $regionId = $this->input('region_id');
            if (! $regionId) {
                // Hierarchical administrative selections are validated by the rules above.
                return;
            }

            $region = Region::find($regionId);
            if ($this->input('latitude') === null || $this->input('longitude') === null) {
                return;
            }

            $latitude = (float) $this->input('latitude');
            $longitude = (float) $this->input('longitude');
            if ($region && $region->min_latitude !== null && $region->max_latitude !== null
                && ($latitude < (float) $region->min_latitude || $latitude > (float) $region->max_latitude)) {
                $validator->errors()->add('latitude', 'Titik koordinat berada di luar batas wilayah yang dipilih.');
            }
            if ($region && $region->min_longitude !== null && $region->max_longitude !== null
                && ($longitude < (float) $region->min_longitude || $longitude > (float) $region->max_longitude)) {
                $validator->errors()->add('longitude', 'Titik koordinat berada di luar batas wilayah yang dipilih.');
            }
        });
    }

    public function messages(): array
    {
        return [
            'report_type.required' => 'Jenis kejadian wajib dipilih.',
            'report_type.in' => 'Jenis kejadian harus berupa titik api, asap, atau dugaan pembakaran.',
            'urgency_level.required' => 'Tingkat urgensi wajib dipilih.',
            'urgency_level.in' => 'Tingkat urgensi tidak valid.',
            'latitude.numeric' => 'Latitude harus berupa angka.',
            'latitude.between' => 'Latitude harus berada antara -90 dan 90.',
            'longitude.numeric' => 'Longitude harus berupa angka.',
            'longitude.between' => 'Longitude harus berada antara -180 dan 180.',
            'region_id.exists' => 'Wilayah tidak ditemukan atau sedang tidak aktif.',
            'occurred_at.required' => 'Waktu kejadian wajib diisi.',
            'occurred_at.date' => 'Format waktu kejadian tidak valid.',
            'occurred_at.before_or_equal' => 'Waktu kejadian tidak boleh melebihi waktu sekarang.',
            'is_anonymous.boolean' => 'Pilihan anonim tidak valid.',
            'reporter_name.required_if' => 'Nama wajib diisi jika laporan tidak anonim.',
            'reporter_email.required_if' => 'Email wajib diisi jika laporan tidak anonim.',
            'reporter_email.email' => 'Format email pelapor tidak valid.',
            'reporter_phone.regex' => 'Format nomor telepon pelapor tidak valid.',
            'identity_consent.required_if' => 'Persetujuan penggunaan identitas wajib diberikan jika laporan tidak anonim.',
            'identity_consent.accepted' => 'Persetujuan penggunaan identitas harus disetujui.',
            'arson_notes.required_if' => 'Keterangan dugaan pembakaran wajib diisi.',
            'photo.file' => 'Bukti harus berupa berkas foto yang valid.',
            'photo.max' => 'Ukuran foto bukti maksimal 10 MB.',
            'photo.mimes' => 'Foto bukti harus berformat JPG, JPEG, PNG, atau WebP.',
            'evidences.max' => 'Maksimal 5 foto bukti dapat diunggah.',
            'photos.max' => 'Maksimal 5 foto bukti dapat diunggah.',
            'evidences.*.max' => 'Ukuran setiap foto bukti maksimal 10 MB.',
            'photos.*.max' => 'Ukuran setiap foto bukti maksimal 10 MB.',
            'evidences.*.mimes' => 'Foto bukti harus berformat JPG, JPEG, PNG, atau WebP.',
            'photos.*.mimes' => 'Foto bukti harus berformat JPG, JPEG, PNG, atau WebP.',
        ];
    }
}