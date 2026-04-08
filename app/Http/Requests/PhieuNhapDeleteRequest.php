<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PhieuNhapDeleteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'id'       => 'required|exists:phieu_nhaps,id',
            'ma_phieu' => 'required',
        ];
    }

    public function messages(): array
    {
        return [
            'id.required'      => 'ID không được để trống',
            'id.exists'        => 'Phiếu nhập không tồn tại',
            'ma_phieu.required' => 'Mã phiếu nhập không được để trống',
        ];
    }
}
