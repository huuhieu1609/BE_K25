<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PhanQuyenRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'id_chuc_vu'   => 'required|exists:chuc_vus,id',
            'id_chuc_nang' => 'required|exists:chuc_nangs,id',
        ];
    }

    public function messages(): array
    {
        return [
            'id_chuc_vu.required'   => 'Chức vụ không được để trống',
            'id_chuc_nang.required' => 'Chức năng không được để trống',
        ];
    }
}
