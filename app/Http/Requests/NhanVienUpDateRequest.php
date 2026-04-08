<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class NhanVienUpDateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'id'            => 'required|integer|exists:nhan_viens,id',
            'ho_va_ten'     => 'required|max:50|min:2|string',
            'so_dien_thoai' => 'required|digits:10',
            'email'         => 'required|email',
            'password'      => 'nullable|min:6|string',
            'hash_password' => 'nullable',
            'dia_chi'       => 'required|string',
            'ngay_sinh'     => 'required|date',
            'gioi_tinh'     => 'required|in:Nam,Nu,Khac',
            'tinh_trang'    => 'required|in:0,1',
            'id_chuc_vu'    => 'required|exists:chuc_vus,id',
            'is_master'     => 'required|in:0,1',
        ];
    }

     public function messages(): array
    {
        return [
            'id.required'               => 'ID không được để trống',
            'id.integer'                => 'ID phải là số',
            'id.exists'                 => 'ID không tồn tại',
            'ho_va_ten.required'        => 'Họ và tên không được để trống',
            'ho_va_ten.max'             => 'Họ và tên không được vượt quá 50 ký tự',
            'ho_va_ten.min'             => 'Họ và tên không được dưới 2 ký tự',
            'ho_va_ten.string'          => 'Họ và tên phải là chuỗi',
            'so_dien_thoai.digits'      => 'Số điện thoại phải là 10 số',
            'so_dien_thoai.unique'      => 'Số điện thoại đã tồn tại',
            'email.email'               => 'Email không đúng định dạng',
            'email.unique'              => 'Email đã tồn tại',
            'password.min'              => 'Mật khẩu không được dưới 6 ký tự',
            'password.string'           => 'Mật khẩu phải là chuỗi',
            'hash_password.string'      => 'Hash mật khẩu phải là chuỗi',
            'dia_chi.string'            => 'Địa chỉ phải là chuỗi',
            'ngay_sinh.date'            => 'Ngày sinh không đúng định dạng',
            'gioi_tinh.in'              => 'Giới tính không hợp lệ',
            'tinh_trang.in'             => 'Tình trạng không hợp lệ',
            'id_chuc_vu.exists'         => 'Chức vụ không tồn tại',
        ];
    }
}
