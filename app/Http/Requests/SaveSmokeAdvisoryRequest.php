<?php

namespace App\Http\Requests;

use App\Support\RoleSlug;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SaveSmokeAdvisoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->user();

        return $user?->is_active === true
            && $user->role
            && in_array($user->role->slug, [RoleSlug::ADMIN_DINAS, RoleSlug::OPERATOR_PUSAT, RoleSlug::BPBD_DAMKAR], true);
    }

    public function rules(): array
    {
        return [
            'advisory_type' => ['required', Rule::in(['keselamatan', 'kesehatan', 'layanan_pengungsian', 'darurat'])],
            'severity_level' => ['required', Rule::in(['informasi', 'waspada', 'siaga', 'darurat'])],
            'title' => ['required', 'string', 'max:180'],
            'message' => ['required', 'string', 'max:5000'],
            'service_name' => ['nullable', 'string', 'max:180', 'required_if:advisory_type,layanan_pengungsian'],
            'service_address' => ['nullable', 'string', 'max:500', 'required_if:advisory_type,layanan_pengungsian'],
            'service_phone' => ['nullable', 'string', 'max:40'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'starts_at' => ['nullable', 'date'],
            'ends_at' => ['nullable', 'date', 'after_or_equal:starts_at'],
            'is_emergency' => ['nullable', 'boolean'],
            'is_published' => ['nullable', 'boolean'],
        ];
    }

    public function attributes(): array
    {
        return [
            'advisory_type' => 'jenis informasi',
            'severity_level' => 'tingkat status',
            'service_name' => 'nama titik layanan/pengungsian',
            'service_address' => 'alamat titik layanan/pengungsian',
            'starts_at' => 'mulai berlaku',
            'ends_at' => 'berakhir',
        ];
    }
}