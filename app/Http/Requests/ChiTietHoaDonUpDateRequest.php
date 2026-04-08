<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class ChiTietHoaDonUpDateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }
    public function rules(): array
    {
        return [
            'id'          => 'required|integer|exists:chi_tiet_hoa_dons,id',
            'id_hoa_don'  => 'required|integer|exists:hoa_dons,id',
            'id_san_pham' => 'required|integer|exists:san_phams,id',
            'id_lo_hang'  => 'nullable|string|max:255',
            'so_luong'    => 'required|integer|min:1',
            'don_gia'     => 'required|numeric|min:0',
            'giam_gia'    => 'nullable|numeric|min:0',
            'thue_vat'    => 'nullable|numeric|min:0',
            'thanh_tien'  => 'required|numeric|min:0',
        ];
    }

    public function messages(): array
    {
        return [
            'id.required'          => 'ID không được để trống',
            'id.exists'            => 'ID chi tiết hóa đơn không tồn tại',
            'id_hoa_don.required'  => 'ID hóa đơn không được để trống',
            'id_hoa_don.exists'    => 'ID hóa đơn không tồn tại',
            'id_san_pham.required' => 'ID sản phẩm không được để trống',
            'id_san_pham.integer'   => 'ID sản phẩm phải là một số nguyên',
            'id_san_pham.exists'   => 'ID sản phẩm không tồn tại',
            'id_lo_hang.string'    => 'ID lô hàng phải là một chuỗi',
            'id_lo_hang.max'       => 'ID lô hàng không được vượt quá 255 ký tự',
            'so_luong.required'    => 'Số lượng không được để trống',
            'so_luong.integer'     => 'Số lượng phải là một số nguyên',
            'so_luong.min'         => 'Số lượng phải ít nhất là 1',
            'don_gia.required'     => 'Đơn giá không được để trống',
            'don_gia.numeric'      => 'Đơn giá phải là một số',
            'don_gia.min'          => 'Đơn giá phải lớn hơn hoặc bằng 0',
            'giam_gia.numeric'     => 'Giảm giá phải là một số',
            'giam_gia.min'         => 'Giảm giá phải lớn hơn hoặc bằng 0',
            'thue_vat.numeric'     => 'Thuế VAT phải là một số',
            'thue_vat.min'         => 'Thuế VAT phải lớn hơn hoặc bằng 0',
            'thanh_tien.required'  => 'Thành tiền không được để trống',
        ];
    }
}
