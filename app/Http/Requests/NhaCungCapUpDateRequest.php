<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class NhaCungCapUpDateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'id'            => 'required|exists:nha_cung_caps,id',
            'ten'           => 'required|max:255',
            'so_dien_thoai' => 'required|max:15',
            'email'         => 'nullable|email|max:255',
            'dia_chi'       => 'nullable|max:255',
            'ma_so_thue'    => 'nullable|max:20',
            'ghi_chu'       => 'nullable',
        ];
    }

    public function messages(): array
    {
        return [
            'id.required'            => 'ID không được để trống',
            'id.exists'              => 'ID không tồn tại',
            'ten.required'           => 'Tên nhà cung cấp không được để trống',
            'ten.max'                => 'Tên nhà cung cấp không được vượt quá 255 ký tự',
            'so_dien_thoai.required' => 'Số điện thoại không được để trống',
            'so_dien_thoai.max'      => 'Số điện thoại không được vượt quá 15 ký tự',
            'email.email'            => 'Email không đúng định dạng',
        ];
    }
}
