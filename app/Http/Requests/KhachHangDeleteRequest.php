<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class KhachHangDeleteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'id'     => 'required|exists:khach_hangs,id',
            'ho_ten' => 'required|max:255',
        ];
    }

    public function messages(): array
    {
        return [
            'id.required'     => 'ID không được để trống',
            'id.exists'       => 'Khách hàng không tồn tại',
            'ho_ten.required' => 'Họ tên khách hàng không được để trống',
        ];
    }
}
