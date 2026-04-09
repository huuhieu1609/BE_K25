<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CaLamViecRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nhan_vien_id'  => 'required|exists:nhan_viens,id',
            'gio_mo'        => 'required',
            'tien_dau_ca'   => 'required|numeric|min:0',
            'tien_ket_ca'   => 'nullable|numeric|min:0',
            'chenh_lech'    => 'nullable|numeric|min:0',
            'ghi_chu'       => 'nullable',
            'trang_thai'    => 'required|in:0,1',
        ];
    }

    public function messages(): array
    {
        return [
            'nhan_vien_id.required' => 'Nhân viên không được để trống',
            'nhan_vien_id.exists'   => 'Nhân viên không tồn tại',
            'gio_mo.required'       => 'Giờ mở ca không được để trống',
            'tien_dau_ca.required'  => 'Tiền đầu ca không được để trống',
            'trang_thai.required'   => 'Trạng thái không được để trống',
            'trang_thai.in'         => 'Trạng thái không hợp lệ',
        ];
    }
}
