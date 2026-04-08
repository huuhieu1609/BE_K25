<?php

namespace App\Http\Controllers;

use App\Models\PhieuNhap;
use App\Http\Requests\PhieuNhapRequest;
use App\Http\Requests\PhieuNhapUpDateRequest;
use App\Http\Requests\PhieuNhapDeleteRequest;
use Illuminate\Http\Request;

class PhieuNhapController extends Controller
{
    public function index()
    {
        $data = PhieuNhap::all();
        return response()->json([
            'status' => 1,
            'data'   => $data,
        ], 200);
    }

    public function create(PhieuNhapRequest $request)
    {
        $data = PhieuNhap::create([
            'id_kho'           => $request->id_kho,
            'id_nha_cung_cap'  => $request->id_nha_cung_cap,
            'id_nhan_vien'     => $request->id_nhan_vien,
            'ma_phieu'         => $request->ma_phieu,
            'ngay_nhap'        => $request->ngay_nhap,
            'tong_tien_hang'   => $request->tong_tien_hang,
            'chiet_khau'       => $request->chiet_khau,
            'thue_vat'         => $request->thue_vat,
            'tong_thanh_toan'  => $request->tong_thanh_toan,
            'da_thanh_toan'    => $request->da_thanh_toan,
            'con_no'           => $request->con_no,
            'trang_thai'       => $request->trang_thai,
            'ghi_chu'          => $request->ghi_chu,
        ]);
        return response()->json([
            'status' => 1,
            'data'   => $data,
            'message' => 'Thêm phiếu nhập thành công',
        ], 200);
    }

    public function update(PhieuNhapUpDateRequest $request)
    {
        $data = PhieuNhap::where('id', $request->id)
            ->update([
                'id_kho'           => $request->id_kho,
                'id_nha_cung_cap'  => $request->id_nha_cung_cap,
                'id_nhan_vien'     => $request->id_nhan_vien,
                'ma_phieu'         => $request->ma_phieu,
                'ngay_nhap'        => $request->ngay_nhap,
                'tong_tien_hang'   => $request->tong_tien_hang,
                'chiet_khau'       => $request->chiet_khau,
                'thue_vat'         => $request->thue_vat,
                'tong_thanh_toan'  => $request->tong_thanh_toan,
                'da_thanh_toan'    => $request->da_thanh_toan,
                'con_no'           => $request->con_no,
                'trang_thai'       => $request->trang_thai,
                'ghi_chu'          => $request->ghi_chu,
            ]);
        return response()->json([
            'status' => 1,
            'data'   => $data,
            'message' => 'Cập nhật phiếu nhập thành công',
        ], 200);
    }

    public function delete(PhieuNhapDeleteRequest $request, $id)
    {
        $data = PhieuNhap::find($id);
        if (!$data) {
            return response()->json([
                'status' => 0,
                'message' => 'Không tìm thấy phiếu nhập',
            ], 404);
        }
        $data->delete();
        return response()->json([
            'status' => 1,
            'message' => 'Xóa phiếu nhập thành công',
        ], 200);
    }
}
