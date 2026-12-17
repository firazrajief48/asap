<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ChangeReportPriorityRequest extends FormRequest
{
    public function authorize(): bool { return $this->user()?->can('changePriority', $this->route('report')) ?? false; }
    public function rules(): array { return ['priority_level' => ['required', 'in:rendah,sedang,tinggi,kritis']]; }
}