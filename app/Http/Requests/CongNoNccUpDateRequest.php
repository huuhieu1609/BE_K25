<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CongNoNccUpDateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'id'     => 'required|exists:cong_no_nccs,id',
            'id_nha_cung_cap' => 'required|exists:nha_cung_caps,id',
            'id_phieu_nhap' => 'required|exists:phieu_nhaps,id',
            'da_tra' => 'required|numeric|min:0',
            'con_no' => 'required|numeric|min:0',
            'tong_no' => 'required|numeric|min:0',
        ];
    }

    public function messages(): array
    {
        return [
            'id.required'     => 'ID không được để trống',
            'id.exists'       => 'ID không tồn tại',
            'id_nha_cung_cap.required' => 'Nhà cung cấp không được để trống',
            'id_nha_cung_cap.exists' => 'Nhà cung cấp không tồn tại',
            'id_phieu_nhap.required' => 'Phiếu nhập không được để trống',   
            'id_phieu_nhap.exists' => 'Phiếu nhập không tồn tại',
            'da_tra.required' => 'Tiền đã trả không được để trống',
            'con_no.required' => 'Còn nợ không được để trống',
            'tong_no.required' => 'Tổng nợ không được để trống',
            'tong_no.numeric' => 'Tổng nợ phải là số',
            'con_no.numeric' => 'Còn nợ phải là số',
            'da_tra.numeric' => 'Tiền đã trả phải là số',
            'tong_no.min' => 'Tổng nợ phải lớn hơn hoặc bằng 0',
            'con_no.min' => 'Còn nợ phải lớn hơn hoặc bằng 0',
            'da_tra.min' => 'Tiền đã trả phải lớn hơn hoặc bằng 0',
        ];
    }
}
