<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class KhoDeleteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'id'  => 'required|exists:khos,id',
            'ten' => 'required|max:255',
        ];
    }

    public function messages(): array
    {
        return [
            'id.required'  => 'ID không được để trống',
            'id.exists'    => 'Kho không tồn tại',
            'ten.required' => 'Tên kho không được để trống',
        ];
    }
}
