<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CongNoNccDeleteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'id' => 'required|exists:cong_no_nccs,id',
        ];
    }

    public function messages(): array
    {
        return [
            'id.required' => 'ID không được để trống',
            'id.exists'   => 'Công nợ không tồn tại',
        ];
    }
}
