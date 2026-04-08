<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class NhanVienCreateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }
    public function rules(): array
    {
        return [
            'ho_va_ten'     => 'required|max:50|min:2|string',
            'so_dien_thoai' => 'required|digits:10|unique:nhan_viens',
            'email'         => 'required|email|unique:nhan_viens',
            'password'      => 'required|min:6|string',
            'dia_chi'       => 'required|string',
            'ngay_sinh'     => 'required|date',
            'gioi_tinh'     => 'required|in:Nam,Nu,Khac',
            'tinh_trang'    => 'required|in:0,1',
            'id_chuc_vu'    => 'required|exists:chuc_vus,id',
            'is_master'     => 'nullable|in:0,1',
        ];
    }

    public function messages(): array
    {
        return [
            'ho_va_ten.required'        => 'Họ và tên không được để trống',
            'ho_va_ten.max'             => 'Họ và tên không được vượt quá 50 ký tự',
            'ho_va_ten.min'             => 'Họ và tên không được dưới 2 ký tự',
            'ho_va_ten.string'          => 'Họ và tên phải là chuỗi',
            'so_dien_thoai.required'    => 'Số điện thoại không được để trống',
            'so_dien_thoai.digits'      => 'Số điện thoại phải là 10 số',
            'so_dien_thoai.unique'      => 'Số điện thoại đã tồn tại',
            'email.required'            => 'Email không được để trống',
            'email.email'               => 'Email không đúng định dạng',
            'email.unique'              => 'Email đã tồn tại',
            'password.required'         => 'Mật khẩu không được để trống',
            'password.min'              => 'Mật khẩu không được dưới 6 ký tự',
            'password.string'           => 'Mật khẩu phải là chuỗi',
            'dia_chi.required'          => 'Địa chỉ không được để trống',
            'dia_chi.string'            => 'Địa chỉ phải là chuỗi',
            'ngay_sinh.required'        => 'Ngày sinh không được để trống',
            'ngay_sinh.date'            => 'Ngày sinh không đúng định dạng',
            'gioi_tinh.required'        => 'Giới tính không được để trống',
            'gioi_tinh.in'              => 'Giới tính không hợp lệ',
            'tinh_trang.required'       => 'Tình trạng không được để trống',
            'tinh_trang.in'             => 'Tình trạng không hợp lệ',
            'id_chuc_vu.required'       => 'Chức vụ không được để trống',
            'id_chuc_vu.exists'         => 'Chức vụ không tồn tại',
            'id_master.required'        => 'Master không được để trống',
            'id_master.exists'          => 'Master không tồn tại',
        ];
    }
}
