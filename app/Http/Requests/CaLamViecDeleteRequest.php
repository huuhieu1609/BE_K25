<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CaLamViecDeleteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'id' => 'required|exists:ca_lam_viecs,id',
        ];
    }

    public function messages(): array
    {
        return [
            'id.required' => 'ID không được để trống',
            'id.exists'   => 'Ca làm việc không tồn tại',
        ];
    }
}
