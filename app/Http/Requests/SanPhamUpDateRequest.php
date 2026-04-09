<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SanPhamUpDateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'id'                  => 'required|exists:san_phams,id',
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
            'id_kho'              => 'required|exists:khos,id',
            'id_loai_san_pham'    => 'required|exists:loai_san_phams,id',
            'mo_ta'               => 'nullable|string',
        ];
    }

    public function messages(): array
    {
        return [
            'id.required'           => 'ID không được để trống',
            'id.exists'             => 'ID không tồn tại',
            'ten_san_pham.required' => 'Tên sản phẩm không được để trống',
            'id_kho.required'       => 'Vui lòng chọn kho',
            'id_kho.exists'         => 'Kho không tồn tại',
        ];
    }
}
