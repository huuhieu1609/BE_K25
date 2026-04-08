<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class KhoUpDateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'id'      => 'required|exists:khos,id',
            'ten'     => 'required|max:255',
            'ghi_chu' => 'nullable',
        ];
    }

    public function messages(): array
    {
        return [
            'id.required'  => 'ID không được để trống',
            'id.exists'    => 'ID không tồn tại',
            'ten.required' => 'Tên kho không được để trống',
        ];
    }
}
