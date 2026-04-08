<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SanPhamRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'ten_san_pham'        => 'required|max:255',
            'hinh_anh'            => 'nullable|string',
            'don_vi_tinh'         => 'nullable|string',
            'quan_ly_lo'          => 'required|in:0,1',
            'quan_ly_serial'      => 'required|in:0,1',
            'thue_vat'            => 'required|numeric|min:0',
            'gia_nhap_mac_dinh'   => 'required|numeric|min:0',
            'gia_ban_mac_dinh'    => 'required|numeric|min:0',
            'ton_toi_thieu'       => 'required|integer|min:0',
            'trang_thai'          => 'required|in:0,1',
        ];
    }

    public function messages(): array
    {
        return [
            'ten_san_pham.required' => 'Tên sản phẩm không được để trống',
            'quan_ly_lo.required'   => 'Quản lý lô không được để trống',
            'thue_vat.numeric'      => 'Thuế VAT phải là số',
            'gia_nhap_mac_dinh.min' => 'Giá nhập mặc định không được âm',
            'gia_ban_mac_dinh.min'  => 'Giá bán mặc định không được âm',
        ];
    }
}
