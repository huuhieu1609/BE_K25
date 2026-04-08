<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class KhuyenMaiDeleteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'id'  => 'required|integer|exists:khuyen_mais,id',
            'ten' => 'nullable|max:255',
        ];
    }

    public function messages(): array
    {
        return [
            'id.required'  => 'ID không được để trống',
            'id.integer'   => 'ID phải là số',
            'id.exists'    => 'Khuyến mãi không tồn tại',
            'ten.max'      => 'Tên khuyến mãi không được vượt quá 255 ký tự',
        ];
    }
}
