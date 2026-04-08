<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TonKhoDeleteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'id' => 'required|exists:ton_khos,id',
        ];
    }

    public function messages(): array
    {
        return [
            'id.required' => 'ID không được để trống',
            'id.exists'   => 'Tồn kho không tồn tại',
        ];
    }
}
