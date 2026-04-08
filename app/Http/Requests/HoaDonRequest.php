<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class HoaDonRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'id_ca_lam_viec' => 'required|exists:ca_lam_viecs,id',
            'id_nhan_vien'    => 'required|exists:nhan_viens,id',
            'id_khach_hang'   => 'nullable|exists:khach_hangs,id',
            'ma_hoa_don'      => 'required|unique:hoa_dons,ma_hoa_don',
            'ngay_ban'        => 'required|date',
            'tong_thanh_toan' => 'required|numeric|min:0',
            'loai_thanh_toan' => 'required|in:0,1',
            'tong_tien_hang'  => 'required|numeric|min:0',
            'giam_gia'        => 'nullable|numeric|min:0',
            'thue_vat'        => 'nullable|numeric|min:0',
            'tien_thuc_thu'   => 'required|numeric|min:0',
            'da_thanh_toan'   => 'required|numeric|min:0',
            'con_no'          => 'required|numeric|min:0',
            'ghi_chu'         => 'nullable',
            'trang_thai'      => 'required|in:0,1',
            'is_thanh_toan'   => 'required|in:0,1',
        ];
    }

    public function messages(): array
    {
        return [
            'id_ca_lam_viec.required' => 'Ca làm việc không được để trống',
            'ma_hoa_don.unique'       => 'Mã hóa đơn đã tồn tại',
            'loai_thanh_toan.required' => 'Loại thanh toán không được để trống',
        ];
    }
}
