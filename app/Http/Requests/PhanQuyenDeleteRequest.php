<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PhanQuyenDeleteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'id' => 'required|exists:phan_quyens,id',
        ];
    }

    public function messages(): array
    {
        return [
            'id.required' => 'ID không được để trống',
            'id.exists'   => 'Phân quyền không tồn tại',
        ];
    }
}
