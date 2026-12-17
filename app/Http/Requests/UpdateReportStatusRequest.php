<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateReportStatusRequest extends FormRequest
{
    public function authorize(): bool { return $this->user()?->can('changeStatus', $this->route('report')) ?? false; }
    public function rules(): array
    {
        return [
            'handling_status' => ['required', 'in:baru,diverifikasi,ditugaskan,dalam_penanganan,terkendali,selesai,ditolak'],
            'handling_note' => ['required', 'string', 'max:3000'],
        ];
    }
}