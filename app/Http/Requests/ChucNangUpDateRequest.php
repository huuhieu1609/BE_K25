<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ChucNangUpDateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'id'               => 'required|exists:chuc_nangs,id',
            'ten_chuc_nang'    => 'required|max:255',
            'url_chuc_nang'    => 'required|max:255',
            'method_chuc_nang' => 'required|max:10',
            'tinh_trang'       => 'required|boolean',
        ];
    }

    public function messages(): array
    {
        return [
            'id.required'            => 'ID không được để trống',
            'id.exists'              => 'ID không tồn tại',
            'ten_chuc_nang.required' => 'Tên chức năng không được để trống',
            'tinh_trang.required'    => 'Tình trạng không được để trống',
            'tinh_trang.boolean'     => 'Tình trạng phải là boolean',
        ];
    }
}
