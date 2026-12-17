<?php

namespace App\Http\Requests;

use App\Models\Report;
use Illuminate\Foundation\Http\FormRequest;

class VerifyReportRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('verify', $this->route('report')) ?? false;
    }

    public function rules(): array
    {
        return [
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
            'occurred_at' => ['required', 'date', 'before_or_equal:now'],
            'urgency_level' => ['required', 'in:rendah,sedang,tinggi,kritis'],
            'field_notes' => ['required', 'string', 'max:5000'],
            'photo' => ['nullable', 'file', 'max:10240', 'mimes:jpg,jpeg,png,webp'],
        ];
    }
}