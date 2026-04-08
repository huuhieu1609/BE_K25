<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class KhuyenMaiUpDateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'id'        => 'required|exists:khuyen_mais,id',
            'ma_code'   => 'required|max:50|unique:khuyen_mais,ma_code,'.$this->id,
            'ten'       => 'required|max:255',
            'kieu'      => 'required|in:0,1',
            'gia_tri'   => 'required|numeric|min:0',
            'tu_ngay'   => 'required|date',
            'den_ngay'  => 'required|date|after_or_equal:tu_ngay',
            'dieu_kien_toi_thieu' => 'required|numeric|min:0',
            'trang_thai'=> 'required|in:0,1',
        ];
    }

    public function messages(): array
    {
        return [
            'id.required'      => 'ID không được để trống',
            'id.exists'        => 'ID không tồn tại',
            'ma_code.required' => 'Mã khuyến mãi không được để trống',
            'ma_code.unique'   => 'Mã khuyến mãi đã tồn tại',
            'ten.required'     => 'Tên khuyến mãi không được để trống',
            'dieu_kien_toi_thieu.required' => 'Điều kiện tối thiểu không được để trống',
            'dieu_kien_toi_thieu.numeric'  => 'Điều kiện tối thiểu phải là số',
        ];
    }
}
