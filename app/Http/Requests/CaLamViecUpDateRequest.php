<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CaLamViecUpDateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'id'           => 'required|exists:ca_lam_viecs,id',
            'nhan_vien_id' => 'required|exists:nhan_viens,id',
            'gio_dong'     => 'nullable|date_format:H:i:s',
            'tien_ket_ca'  => 'nullable|numeric|min:0',
            'ghi_chu'      => 'nullable',
        ];
    }

    public function messages(): array
    {
        return [
            'id.required' => 'ID không được để trống',
            'id.exists'   => 'ID không tồn tại',
        ];
    }
}
