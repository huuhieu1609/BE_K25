<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class ChucVuUpDateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }
    public function rules(): array
    {
        return [
            'id'            => 'required|integer|exists:chuc_vus,id',
            'ten_chuc_vu'   => 'required|max:255',
            'slug_chuc_vu'  => 'required|max:255',
            'tinh_trang'    => 'required|boolean',
            'mo_ta'         => 'nullable|string',
        ];
    }
    public function messages(): array
    {
        return [
            'id.required'           => 'ID không được để trống',
            'id.integer'            => 'ID phải là số',
            'id.exists'             => 'ID không tồn tại',
            'ten_chuc_vu.required'  => 'Tên chức vụ không được để trống',
            'ten_chuc_vu.max'       => 'Tên chức vụ không được vượt quá 255 ký tự',
            'slug_chuc_vu.required' => 'Slug chức vụ không được để trống',
            'slug_chuc_vu.max'      => 'Slug chức vụ không được vượt quá 255 ký tự',
            'tinh_trang.required'   => 'Tình trạng không được để trống',
            'tinh_trang.boolean'    => 'Tình trạng phải là boolean',
            'mo_ta.string'          => 'Mô tả phải là chuỗi',
        ];
    }
}
