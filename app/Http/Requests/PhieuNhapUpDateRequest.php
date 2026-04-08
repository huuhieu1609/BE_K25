<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PhieuNhapUpDateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'id'               => 'required|exists:phieu_nhaps,id',
            'id_kho'           => 'required|exists:khos,id',
            'id_nha_cung_cap'  => 'required|exists:nha_cung_caps,id',
            'ma_phieu'         => 'required|unique:phieu_nhaps,ma_phieu,'.$this->id,
            'tong_tien_hang'   => 'required|numeric|min:0',
            'tong_thanh_toan'  => 'required|numeric|min:0',
            'id_nhan_vien'     => 'required|exists:nhan_viens,id',
            'ngay_nhap'        => 'required|date',
            'chiet_khau'       => 'nullable|numeric|min:0',
            'thue_vat'         => 'nullable|numeric|min:0',
            'da_thanh_toan'    => 'nullable|numeric|min:0',
            'con_no'           => 'nullable|numeric|min:0',
            'ghi_chu'          => 'nullable',
            'trang_thai'       => 'required|in:0,1',
        ];
    }

    public function messages(): array
    {
        return [
            'id.required'     => 'ID không được để trống',
            'id.exists'       => 'ID không tồn tại',
            'ma_phieu.unique' => 'Mã phiếu nhập đã tồn tại',
            'id_nhan_vien.required' => 'ID nhân viên không được để trống',
            'id_nhan_vien.exists' => 'ID nhân viên không tồn tại',
            'ngay_nhap.required' => 'Ngày nhập không được để trống',
            'chiet_khau.required' => 'Chiết khấu không được để trống',
            'chiet_khau.numeric' => 'Chiết khấu phải là số',
            'chiet_khau.min' => 'Chiết khấu không được âm',
            'thue_vat.required' => 'Thuế VAT không được để trống',
            'thue_vat.numeric' => 'Thuế VAT phải là số',
            'thue_vat.min' => 'Thuế VAT không được âm',
            'da_thanh_toan.required' => 'Đã thanh toán không được để trống',
            'da_thanh_toan.numeric' => 'Đã thanh toán phải là số',
            'da_thanh_toan.min' => 'Đã thanh toán không được âm',
            'con_no.required' => 'Còn nợ không được để trống',
            'con_no.numeric' => 'Còn nợ phải là số',
            'con_no.min' => 'Còn nợ không được âm',
            'ghi_chu.required' => 'Ghi chú không được để trống',
            'trang_thai.required' => 'Trạng thái không được để trống',
            'trang_thai.in' => 'Trạng thái không hợp lệ',
        ];
    }
}
