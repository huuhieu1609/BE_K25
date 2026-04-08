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
            'id'        => 'required|integer|exists:khuyen_mais,id',
            'ma_code'   => 'required|max:50|unique:khuyen_mais,ma_code,' . $this->id,
            'ten'       => 'required|max:255',
            'kieu'      => 'required|integer|in:0,1',
            'gia_tri'   => 'required|numeric|min:0',
            'tu_ngay'   => 'required|date',
            'den_ngay'  => 'required|date|after_or_equal:tu_ngay',
            'dieu_kien_toi_thieu' => 'required|numeric|min:0',
            'trang_thai' => 'required|integer|in:0,1',
        ];
    }

    public function messages(): array
    {
        return [
            'id.required'      => 'ID không được để trống',
            'id.integer'       => 'ID phải là số',
            'id.exists'        => 'ID không tồn tại',
            'ma_code.required' => 'Mã khuyến mãi không được để trống',
            'ma_code.max'      => 'Mã khuyến mãi không được vượt quá 50 ký tự',
            'ma_code.unique'   => 'Mã khuyến mãi đã tồn tại',
            'ten.required'     => 'Tên khuyến mãi không được để trống',
            'ten.max'          => 'Tên khuyến mãi không được vượt quá 255 ký tự',
            'kieu.required'    => 'Kiểu khuyến mãi không được để trống',
            'kieu.integer'     => 'Kiểu khuyến mãi phải là số',
            'kieu.in'          => 'Kiểu khuyến mãi không hợp lệ',
            'gia_tri.required' => 'Giá trị không được để trống',
            'gia_tri.numeric'  => 'Giá trị phải là số',
            'gia_tri.min'      => 'Giá trị phải lớn hơn hoặc bằng 0',
            'tu_ngay.required' => 'Ngày bắt đầu không được để trống',
            'tu_ngay.date'     => 'Ngày bắt đầu không đúng định dạng',
            'den_ngay.required' => 'Ngày kết thúc không được để trống',
            'den_ngay.date' => 'Ngày kết thúc không đúng định dạng',
            'den_ngay.after_or_equal' => 'Ngày kết thúc phải sau hoặc bằng ngày bắt đầu',
            'dieu_kien_toi_thieu.required' => 'Điều kiện tối thiểu không được để trống',
            'dieu_kien_toi_thieu.numeric'  => 'Điều kiện tối thiểu phải là số',
            'dieu_kien_toi_thieu.min'  => 'Điều kiện tối thiểu phải lớn hơn hoặc bằng 0',
            'trang_thai.required' => 'Trạng thái không được để trống',
            'trang_thai.integer' => 'Trạng thái phải là số',
            'trang_thai.in' => 'Trạng thái không hợp lệ',
        ];
    }
}
