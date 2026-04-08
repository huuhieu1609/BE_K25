<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ChucNangDeleteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'id'            => 'required|exists:chuc_nangs,id',
            'ten_chuc_nang' => 'required',
        ];
    }

    public function messages(): array
    {
        return [
            'id.required'            => 'ID không được để trống',
            'id.exists'              => 'Chức năng không tồn tại',
            'ten_chuc_nang.required' => 'Tên chức năng không được để trống',
        ];
    }
}
