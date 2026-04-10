<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class KhachHangUpDateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'id'            => 'required|exists:khach_hangs,id',
            'ho_ten'        => 'required|max:255',
            'so_dien_thoai' => 'required|max:15',
            'email'         => 'nullable|email|max:255',
            'dia_chi'       => 'nullable|max:255',
            'ghi_chu'       => 'nullable',
            'password'      => 'nullable|min:6',
            'trang_thai'    => 'required|integer|in:0,1',
        ];
    }

    public function messages(): array
    {
        return [
            'id.required'            => 'ID không được để trống',
            'id.exists'              => 'ID không tồn tại',
            'ho_ten.required'        => 'Họ tên không được để trống',
            'so_dien_thoai.required' => 'Số điện thoại không được để trống',
            'trang_thai.required'    => 'Trạng thái không được để trống',
        ];
    }
}
