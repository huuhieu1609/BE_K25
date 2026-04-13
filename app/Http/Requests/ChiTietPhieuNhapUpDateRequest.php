<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ChiTietPhieuNhapUpDateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'id' => 'required|integer|exists:chi_tiet_phieu_nhaps,id',
            'id_phieu_nhap' => 'required|integer|exists:phieu_nhaps,id|unique:chi_tiet_phieu_nhaps,id_phieu_nhap,' . $this->id,
            'id_san_pham' => 'required|integer|exists:san_phams,id',
            'id_lo_hang' => 'nullable|string|max:255',
            'so_luong' => 'required|integer|min:1',
            'don_gia' => 'required|numeric|min:0',
            'chiet_khau' => 'nullable|numeric|min:0',
            'thue_vat' => 'nullable|numeric|min:0',
            'thanh_tien' => 'required|numeric|min:0',
            'ghi_chu' => 'nullable|string',
        ];
    }

    public function messages(): array
    {
        return [
            'id.required' => 'ID không được để trống',
            'id.exists' => 'ID chi tiết phiếu nhập không tồn tại',
            'id_phieu_nhap.required' => 'ID phiếu nhập không được để trống',
            'id_phieu_nhap.exists' => 'ID phiếu nhập không tồn tại',
            'id_phieu_nhap.unique' => 'Mỗi phiếu nhập chỉ được có 1 chi tiết',
            'id_san_pham.required' => 'ID sản phẩm không được để trống',
            'id_san_pham.exists' => 'ID sản phẩm không tồn tại',
            'so_luong.required' => 'Số lượng không được để trống',
            'so_luong.min' => 'Số lượng phải ít nhất là 1',
            'don_gia.required' => 'Đơn giá không được để trống',
            'thanh_tien.required' => 'Thành tiền không được để trống',
        ];
    }
}
