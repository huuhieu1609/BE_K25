<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TonKhoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'id_kho'      => 'required|exists:khos,id',
            'id_san_pham' => 'required|exists:san_phams,id',
            'so_luong'    => 'required|integer|min:0',
        ];
    }

    public function messages(): array
    {
        return [
            'id_kho.required'      => 'Kho không được để trống',
            'id_san_pham.required' => 'Sản phẩm không được để trống',
            'so_luong.required'    => 'Số lượng không được để trống',
        ];
    }
}
