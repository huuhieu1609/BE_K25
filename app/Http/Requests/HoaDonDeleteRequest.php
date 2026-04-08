<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class HoaDonDeleteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'id'         => 'required|exists:hoa_dons,id',
            'ma_hoa_don' => 'required',
        ];
    }

    public function messages(): array
    {
        return [
            'id.required'       => 'ID không được để trống',
            'id.exists'         => 'Hóa đơn không tồn tại',
            'ma_hoa_don.required' => 'Mã hóa đơn không được để trống',
        ];
    }
}
