<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CongNoNccRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'id_nha_cung_cap' => 'required|exists:nha_cung_caps,id',
            'id_phieu_nhap'    => 'required|exists:phieu_nhaps,id',
            'tong_no'          => 'required|numeric|min:0',
            'con_no'           => 'required|numeric|min:0',
            'da_tra'           => 'required|numeric|min:0',
        ];
    }

    public function messages(): array
    {
        return [
            'id_nha_cung_cap.required' => 'Nhà cung cấp không được để trống',
            'id_phieu_nhap.required'    => 'Phiếu nhập không được để trống',
            'tong_no.required'          => 'Tổng nợ không được để trống',
            'con_no.required'           => 'Còn nợ không được để trống',
            'da_tra.required'           => 'Đã trả không được để trống',
        ];
    }
}
