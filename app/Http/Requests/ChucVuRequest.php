<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class ChucVuRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }
    public function rules(): array
    {
        return [
            'ten_chuc_vu'       => 'required',
            'slug_chuc_vu'      => 'required',
            'tinh_trang'        => 'required|boolean',
            'mo_ta'             => 'nullable|string',
        ];
    }
    public function messages()
    {
        return [
            'ten_chuc_vu.required'    => 'Tên chức vụ không được để trống',
            'slug_chuc_vu.required'   => 'Slug chức vụ không được để trống',
            'tinh_trang.required'     => 'Tình trạng không được để trống',
            'tinh_trang.string'       => 'Tình trạng phải là chuỗi',
            'mo_ta.string'            => 'Mô tả phải là chuỗi',
        ];
    }
}
