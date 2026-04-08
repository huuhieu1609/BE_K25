<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class HoaDonUpDateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'id'              => 'required|exists:hoa_dons,id',
            'ma_hoa_don'      => 'required|unique:hoa_dons,ma_hoa_don,'.$this->id,
            'tong_thanh_toan' => 'required|numeric|min:0',
            'is_thanh_toan'   => 'required|in:0,1',
            'id_ca_lam_viec'  => 'required|exists:ca_lam_viecs,id',
            'id_nhan_vien'    => 'required|exists:nhan_viens,id',
            'ngay_ban'        => 'required|date',
            'tong_tien_hang'  => 'required|numeric|min:0',
            'giam_gia'        => 'required|numeric|min:0',
            'thue_vat'        => 'required|numeric|min:0',
            'loai_thanh_toan' => 'required|in:0,1',
            'trang_thai'      => 'required|in:0,1',
        ];
    }

    public function messages(): array
    {
        return [
            'id.required'       => 'ID không được để trống',
            'id.exists'         => 'ID không tồn tại',
            'ma_hoa_don.unique' => 'Mã hóa đơn đã tồn tại',
            'id_ca_lam_viec.required' => 'ID ca làm việc không được để trống',
            'id_ca_lam_viec.exists' => 'ID ca làm việc không tồn tại',
            'id_nhan_vien.required' => 'ID nhân viên không được để trống',
            'id_nhan_vien.exists' => 'ID nhân viên không tồn tại',
            'ngay_ban.required' => 'Ngày bán không được để trống',
            'ngay_ban.date' => 'Ngày bán không hợp lệ',
            'tong_tien_hang.required' => 'Tổng tiền hàng không được để trống',
            'tong_tien_hang.numeric' => 'Tổng tiền hàng phải là số',
            'giam_gia.required' => 'Giảm giá không được để trống',
            'giam_gia.numeric' => 'Giảm giá phải là số',
            'thue_vat.required' => 'Thuế VAT không được để trống',
            'thue_vat.numeric' => 'Thuế VAT phải là số',
            'loai_thanh_toan.required' => 'Loại thanh toán không được để trống',
            'loai_thanh_toan.in' => 'Loại thanh toán không hợp lệ',
            'trang_thai.required' => 'Trạng thái không được để trống',
            'trang_thai.in' => 'Trạng thái không hợp lệ',
        ];
    }
}
