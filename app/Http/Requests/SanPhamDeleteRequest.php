<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SanPhamDeleteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'id'           => 'required|exists:san_phams,id',
            'ten_san_pham' => 'required|max:255',
        ];
    }

    public function messages(): array
    {
        return [
            'id.required'           => 'ID không được để trống',
            'id.exists'             => 'Sản phẩm không tồn tại',
            'ten_san_pham.required' => 'Tên sản phẩm không được để trống',
        ];
    }
}
