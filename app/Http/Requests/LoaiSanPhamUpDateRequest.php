<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class LoaiSanPhamUpDateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'id'         => 'required|integer|exists:loai_san_phams,id',
            'ten'        => 'required|max:255',
            'mo_ta'      => 'nullable|string',
            'trang_thai' => 'required|integer|in:0,1',
        ];
    }

    public function messages(): array
    {
        return [
            'id.required'         => 'ID không được để trống',
            'id.integer'          => 'ID phải là số',
            'id.exists'           => 'ID không tồn tại',
            'ten.required'        => 'Tên loại sản phẩm không được để trống',
            'ten.max'             => 'Tên loại sản phẩm không được vượt quá 255 ký tự',
            'mo_ta.string'        => 'Mô tả phải là chuỗi',
            'trang_thai.required' => 'Trạng thái không được để trống',
            'trang_thai.integer'  => 'Trạng thái phải là số nguyên',
            'trang_thai.in'       => 'Trạng thái chỉ nhận 0 hoặc 1',
        ];
    }
}
