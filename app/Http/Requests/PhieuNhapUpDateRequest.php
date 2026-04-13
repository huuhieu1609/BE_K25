<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PhieuNhapUpDateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $id = $this->route('id') ?? $this->id;

        return [
            'id_kho' => 'required|exists:khos,id',
            'id_nha_cung_cap' => 'required|exists:nha_cung_caps,id',
            'id_nhan_vien' => 'required|exists:nhan_viens,id',
            'ma_phieu' => 'nullable|string|unique:phieu_nhaps,ma_phieu,' . $id,
            'ngay_nhap' => 'required|date',
            'chiet_khau' => 'nullable|numeric|min:0',
            'thue_vat' => 'nullable|numeric|min:0',
            'da_thanh_toan' => 'nullable|numeric|min:0',
            'trang_thai' => 'nullable|in:0,1',
            'ghi_chu' => 'nullable|string',
            'id_san_pham' => 'required|exists:san_phams,id',
            'so_luong' => 'required|numeric|min:1',
            'don_gia' => 'required|numeric|min:0',
            'id_lo_hang' => 'nullable|string',
            'chiet_khau_san_pham' => 'nullable|numeric|min:0',
            'thue_vat_san_pham' => 'nullable|numeric|min:0',
            'ghi_chu_san_pham' => 'nullable|string',
        ];
    }

    public function messages(): array
    {
        return [
            'id_kho.required' => 'Kho không được để trống',
            'id_nha_cung_cap.required' => 'Nhà cung cấp không được để trống',
            'id_nhan_vien.required' => 'Nhân viên không được để trống',
            'ma_phieu.unique' => 'Mã phiếu nhập đã tồn tại',
            'ngay_nhap.required' => 'Ngày nhập không được để trống',
            'id_san_pham.required' => 'Sản phẩm không được để trống',
            'id_san_pham.exists' => 'Sản phẩm không tồn tại',
            'so_luong.required' => 'Số lượng không được để trống',
            'so_luong.min' => 'Số lượng phải lớn hơn hoặc bằng 1',
            'don_gia.required' => 'Đơn giá không được để trống',
        ];
    }
}
