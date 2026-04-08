<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PhanQuyenUpDateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'id'           => 'required|exists:phan_quyens,id',
            'id_chuc_vu'   => 'required|exists:chuc_vus,id',
            'id_chuc_nang' => 'required|exists:chuc_nangs,id',
        ];
    }

    public function messages(): array
    {
        return [
            'id.required' => 'ID không được để trống',
            'id.exists'   => 'ID không tồn tại',
        ];
    }
}
