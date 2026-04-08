<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class KhuyenMaiSanPhamUpDateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'id'            => 'required|exists:khuyen_mai_san_phams,id',
            'id_khuyen_mai' => 'required|exists:khuyen_mais,id',
            'id_san_pham'   => 'required|exists:san_phams,id',
        ];
    }

    public function messages(): array
    {
        return [
            'id.required' => 'ID không được để trống',
            'id.exists'   => 'ID không tồn tại',
            'id_khuyen_mai.required' => 'ID khuyến mãi không được để trống',
            'id_khuyen_mai.exists'   => 'ID khuyến mãi không tồn tại',
            'id_san_pham.required' => 'ID sản phẩm không được để trống',
            'id_san_pham.exists'   => 'ID sản phẩm không tồn tại',
        ];
    }
}
