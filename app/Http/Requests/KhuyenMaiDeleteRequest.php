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
            'id'  => 'required|exists:khuyen_mais,id',
            'ten' => 'required|max:255',
        ];
    }

    public function messages(): array
    {
        return [
            'id.required'  => 'ID không được để trống',
            'id.exists'    => 'Khuyến mãi không tồn tại',
            'ten.required' => 'Tên khuyến mãi không được để trống',
        ];
    }
}
