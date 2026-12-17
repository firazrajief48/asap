<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AssignReportRequest extends FormRequest
{
    public function authorize(): bool { return $this->user()?->can('assign', $this->route('report')) ?? false; }
    public function rules(): array
    {
        return [
            'agency_name' => ['required', 'in:Dinas Kehutanan Provinsi Jawa Timur,BNPB,POLRI,Dinas Pemadam Kebakaran/BPBD'],
            'unit_name' => ['nullable', 'string', 'max:150'],
            'assigned_to_user_id' => ['nullable', 'integer', 'exists:users,id'],
            'contact_phone' => ['nullable', 'string', 'max:30'],
            'assignment_note' => ['nullable', 'string', 'max:2000'],
        ];
    }
}