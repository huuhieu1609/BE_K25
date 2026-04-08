<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class KhuyenMaiRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'ma_code'   => 'required|max:50|unique:khuyen_mais,ma_code',
            'ten'       => 'required|max:255',
            'kieu'      => 'required|in:0,1',
            'gia_tri'   => 'required|numeric|min:0',
            'tu_ngay'   => 'required|date',
            'den_ngay'  => 'required|date|after_or_equal:tu_ngay',
            'trang_thai'=> 'required|in:0,1',
        ];
    }

    public function messages(): array
    {
        return [
            'ma_code.required' => 'Mã khuyến mãi không được để trống',
            'ma_code.unique'   => 'Mã khuyến mãi đã tồn tại',
            'ten.required'     => 'Tên khuyến mãi không được để trống',
            'kieu.required'    => 'Kiểu khuyến mãi không được để trống',
            'gia_tri.numeric'  => 'Giá trị phải là số',
            'tu_ngay.required' => 'Ngày bắt đầu không được để trống',
            'den_ngay.after_or_equal' => 'Ngày kết thúc phải sau hoặc bằng ngày bắt đầu',
        ];
    }
}
