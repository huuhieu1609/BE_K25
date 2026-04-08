<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class KhoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'ten'     => 'required|max:255',
            'ghi_chu' => 'nullable',
        ];
    }

    public function messages(): array
    {
        return [
            'ten.required' => 'Tên kho không được để trống',
            'ten.max'      => 'Tên kho không được vượt quá 255 ký tự',
        ];
    }
}
