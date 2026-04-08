<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class KhuyenMaiSanPhamRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'id_khuyen_mai' => 'required|exists:khuyen_mais,id',
            'id_san_pham'   => 'required|exists:san_phams,id',
        ];
    }

    public function messages(): array
    {
        return [
            'id_khuyen_mai.required' => 'ID khuyến mãi không được để trống',
            'id_san_pham.required'   => 'ID sản phẩm không được để trống',
        ];
    }
}
