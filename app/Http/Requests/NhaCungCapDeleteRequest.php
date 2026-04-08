<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class NhaCungCapDeleteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'id'  => 'required|exists:nha_cung_caps,id',
            'ten' => 'required|max:255',
        ];
    }

    public function messages(): array
    {
        return [
            'id.required'  => 'ID không được để trống',
            'id.exists'    => 'Nhà cung cấp không tồn tại',
            'ten.required' => 'Tên nhà cung cấp không được để trống',
        ];
    }
}
