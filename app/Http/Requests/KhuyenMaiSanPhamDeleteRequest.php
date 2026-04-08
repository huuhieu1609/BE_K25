<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class KhuyenMaiSanPhamDeleteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'id' => 'required|exists:khuyen_mai_san_phams,id',
        ];
    }

    public function messages(): array
    {
        return [
            'id.required' => 'ID không được để trống',
            'id_exists'   => 'Khuyến mãi sản phẩm không tồn tại',
        ];
    }
}
