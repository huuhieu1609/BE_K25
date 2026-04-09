<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PhieuNhapRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'id_kho' => 'required|exists:khos,id',
            'id_nha_cung_cap' => 'required|exists:nha_cung_caps,id',
            'id_nhan_vien' => 'required|exists:nhan_viens,id',
            'ma_phieu' => 'required|unique:phieu_nhaps,ma_phieu',
            'ngay_nhap' => 'required|date',
            'chiet_khau' => 'nullable|numeric|min:0',
            'thue_vat' => 'nullable|numeric|min:0',
            'da_thanh_toan' => 'nullable|numeric|min:0',
            'trang_thai' => 'nullable|in:0,1',
            'ghi_chu' => 'nullable|string',
            'chi_tiet' => 'required|array|min:1',
            'chi_tiet.*.id_san_pham' => 'required|exists:san_phams,id',
            'chi_tiet.*.so_luong' => 'required|numeric|min:0.01',
            'chi_tiet.*.don_gia' => 'required|numeric|min:0',
            'chi_tiet.*.id_lo_hang' => 'nullable|string',
            'chi_tiet.*.chiet_khau' => 'nullable|numeric|min:0',
            'chi_tiet.*.thue_vat' => 'nullable|numeric|min:0',
            'chi_tiet.*.ghi_chu' => 'nullable|string',
            'chi_tiet.*.id_san_pham' => 'required',
        ];
    }

    public function messages(): array
    {
        return [
            'id_kho.required' => 'Kho không được để trống',
            'id_nha_cung_cap.required' => 'Nhà cung cấp không được để trống',
            'ma_phieu.unique' => 'Mã phiếu nhập đã tồn tại',
            'ngay_nhap.required' => 'Ngày nhập không được để trống',
            'chi_tiet.required' => 'Chi tiết phiếu nhập không được để trống',
            'chi_tiet.array' => 'Chi tiết phiếu nhập không hợp lệ',
            'chi_tiet.min' => 'Phiếu nhập phải có ít nhất 1 sản phẩm',
            'chi_tiet.*.id_san_pham.required' => 'ID sản phẩm trong chi tiết phiếu nhập không được để trống',
        ];
    }
}
