<?php

namespace App\Http\Controllers;

use App\Models\ChiTietPhieuNhap;
use App\Http\Requests\ChiTietPhieuNhapRequest;
use App\Http\Requests\ChiTietPhieuNhapUpDateRequest;
use App\Http\Requests\ChiTietPhieuNhapDeleteRequest;
use Illuminate\Http\Request;

class ChiTietPhieuNhapController extends Controller
{
    public function index()
    {
        $data = ChiTietPhieuNhap::all();
        return response()->json([
            'status' => 1,
            'data'   => $data,
        ], 200);
    }

    public function create(ChiTietPhieuNhapRequest $request)
    {
        $data = ChiTietPhieuNhap::create([
            'id_phieu_nhap' => $request->id_phieu_nhap,
            'id_san_pham'   => $request->id_san_pham,
            'so_luong'      => $request->so_luong,
            'don_gia'       => $request->don_gia,
            'thanh_tien'    => $request->thanh_tien,
            'ghi_chu'       => $request->ghi_chu,
        ]);
        return response()->json([
            'status' => 1,
            'data'   => $data,
            'message' => 'Thêm chi tiết phiếu nhập thành công',
        ], 200);
    }

    public function update(ChiTietPhieuNhapUpDateRequest $request)
    {
        $data = ChiTietPhieuNhap::where('id', $request->id)
            ->update([
                'id_phieu_nhap' => $request->id_phieu_nhap,
                'id_san_pham'   => $request->id_san_pham,
                'so_luong'      => $request->so_luong,
                'don_gia'       => $request->don_gia,
                'thanh_tien'    => $request->thanh_tien,
                'ghi_chu'       => $request->ghi_chu,
            ]);
        return response()->json([
            'status' => 1,
            'data'   => $data,
            'message' => 'Cập nhật chi tiết phiếu nhập thành công',
        ], 200);
    }

    public function delete(ChiTietPhieuNhapDeleteRequest $request, $id)
    {
        $data = ChiTietPhieuNhap::find($id);
        if (!$data) {
            return response()->json([
                'status' => 0,
                'message' => 'Không tìm thấy chi tiết phiếu nhập',
            ], 404);
        }
        $data->delete();
        return response()->json([
            'status' => 1,
            'message' => 'Xóa chi tiết phiếu nhập thành công',
        ], 200);
    }
}
