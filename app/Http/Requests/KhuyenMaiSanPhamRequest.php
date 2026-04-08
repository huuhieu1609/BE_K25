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
            'id_khuyen_mai' => 'required|integer|exists:khuyen_mais,id',
            'id_san_pham'   => 'required|integer|exists:san_phams,id|unique:khuyen_mai_san_phams,id_san_pham,NULL,id,id_khuyen_mai,' . $this->id_khuyen_mai,
        ];
    }

    public function messages(): array
    {
        return [
            'id_khuyen_mai.required' => 'ID khuyến mãi không được để trống',
            'id_khuyen_mai.integer' => 'ID khuyến mãi phải là số',
            'id_khuyen_mai.exists' => 'ID khuyến mãi không tồn tại',
            'id_san_pham.required'   => 'ID sản phẩm không được để trống',
            'id_san_pham.integer' => 'ID sản phẩm phải là số',
            'id_san_pham.exists' => 'ID sản phẩm không tồn tại',
            'id_san_pham.unique' => 'Sản phẩm đã được gán cho khuyến mãi này',
        ];
    }
}
