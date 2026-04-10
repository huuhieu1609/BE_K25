<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class KhachHangRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'ho_ten'        => 'required|max:255',
            'so_dien_thoai' => 'required|max:15',
            'email'         => 'nullable|email|max:255',
            'dia_chi'       => 'nullable|max:255',
            'diem_tich_luy' => 'required|integer',
            'ghi_chu'       => 'nullable',
            'password'      => 'required|min:6',
            'trang_thai'    => 'required|integer|in:0,1',
        ];
    }

    public function messages(): array
    {
        return [
            'ho_ten.required'        => 'Họ tên không được để trống',
            'ho_ten.max'             => 'Họ tên không được vượt quá 255 ký tự',
            'so_dien_thoai.required' => 'Số điện thoại không được để trống',
            'so_dien_thoai.max'      => 'Số điện thoại không được vượt quá 15 ký tự',
            'email.email'            => 'Email không đúng định dạng',
            'diem_tich_luy.required' => 'Điểm tích lũy không được để trống',
            'diem_tich_luy.integer'  => 'Điểm tích lũy phải là số nguyên',
            'trang_thai.required'    => 'Trạng thái không được để trống',
            'trang_thai.in'          => 'Trạng thái không hợp lệ',
        ];
    }
}
