<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreReportEvidenceRequest extends FormRequest
{
    public function authorize(): bool { return $this->user()?->can('viewEvidence', $this->route('report')) ?? false; }
    public function rules(): array { return ['file' => ['required', 'file', 'max:10240', 'mimes:jpg,jpeg,png,webp']]; }
}