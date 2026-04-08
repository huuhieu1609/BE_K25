<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PhieuNhapRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'id_kho'           => 'required|exists:khos,id',
            'id_nha_cung_cap'  => 'required|exists:nha_cung_caps,id',
            'id_nhan_vien'     => 'required|exists:nhan_viens,id',
            'ma_phieu'         => 'required|unique:phieu_nhaps,ma_phieu',
            'ngay_nhap'        => 'required|date',
            'tong_tien_hang'   => 'required|numeric|min:0',
            'tong_thanh_toan'  => 'required|numeric|min:0',
            'chiet_khau'       => 'nullable|numeric|min:0',
            'tien_chiet_khau'  => 'nullable|numeric|min:0',
            'tien_thuc_thu'    => 'required|numeric|min:0',
            'da_thanh_toan'    => 'required|numeric|min:0',
            'con_no'           => 'required|numeric|min:0',
            'ghi_chu'          => 'nullable',
            'thue_vat'         => 'nullable|numeric|min:0',
            'trang_thai'       => 'required|in:0,1',
        ];
    }

    public function messages(): array
    {
        return [
            'id_kho.required'          => 'Kho không được để trống',
            'id_nha_cung_cap.required' => 'Nhà cung cấp không được để trống',
            'ma_phieu.unique'          => 'Mã phiếu nhập đã tồn tại',
            'ngay_nhap.required'       => 'Ngày nhập không được để trống',
            'tong_tien_hang.required'  => 'Tổng tiền hàng không được để trống',
            'tong_thanh_toan.required' => 'Tổng thanh toán không được để trống',
            'chiet_khau.required'      => 'Chiết khấu không được để trống',
            'tien_chiet_khau.required' => 'Tiền chiết khấu không được để trống',
            'tien_thuc_thu.required'   => 'Tiền thực thu không được để trống',
            'trang_thai.required'      => 'Trạng thái không được để trống',
        ];
    }
}
