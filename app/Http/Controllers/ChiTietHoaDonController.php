<?php

namespace App\Http\Controllers;

use App\Models\ChiTietHoaDon;
use Illuminate\Http\Request;

class ChiTietHoaDonController extends Controller
{
    public function index()
    {
        $data = ChiTietHoaDon::all();
        return response()->json([
            'status' => 1,
            'data'   => $data,
        ], 200);
    }

    public function create(Request $request)
    {
        $data = ChiTietHoaDon::create([
            'id_hoa_don'  => $request->id_hoa_don,
            'id_san_pham' => $request->id_san_pham,
            'so_luong'    => $request->so_luong,
            'don_gia'     => $request->don_gia,
            'thanh_tien'  => $request->thanh_tien,
        ]);
        return response()->json([
            'status' => 1,
            'data'   => $data,
            'message' => 'Thêm chi tiết hóa đơn thành công',
        ], 200);
    }

    public function update(Request $request)
    {
        $data = ChiTietHoaDon::where('id', $request->id)
            ->update([
                'id_hoa_don'  => $request->id_hoa_don,
                'id_san_pham' => $request->id_san_pham,
                'so_luong'    => $request->so_luong,
                'don_gia'     => $request->don_gia,
                'thanh_tien'  => $request->thanh_tien,
            ]);
        return response()->json([
            'status' => 1,
            'data'   => $data,
            'message' => 'Cập nhật chi tiết hóa đơn thành công',
        ], 200);
    }

    public function delete($id)
    {
        $data = ChiTietHoaDon::find($id);
        if (!$data) {
            return response()->json([
                'status' => 0,
                'message' => 'Không tìm thấy chi tiết hóa đơn',
            ], 404);
        }
        $data->delete();
        return response()->json([
            'status' => 1,
            'message' => 'Xóa chi tiết hóa đơn thành công',
        ], 200);
    }
}
