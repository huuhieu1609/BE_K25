<?php

namespace App\Http\Controllers;

use App\Models\SanPham;
use App\Http\Requests\SanPhamRequest;
use App\Http\Requests\SanPhamUpDateRequest;
use App\Http\Requests\SanPhamDeleteRequest;
use Illuminate\Http\Request;

class SanPhamController extends Controller
{
    public function index()
    {
        $data = SanPham::all();
        return response()->json([
            'status' => 1,
            'data'   => $data,
        ], 200);
    }

    public function create(SanPhamRequest $request)
    {
        $data = SanPham::create([
            'ten_san_pham'      => $request->ten_san_pham,
            'hinh_anh'          => $request->hinh_anh,
            'don_vi_tinh'       => $request->don_vi_tinh,
            'quan_ly_lo'        => $request->quan_ly_lo,
            'quan_ly_serial'    => $request->quan_ly_serial,
            'thue_vat'          => $request->thue_vat,
            'gia_nhap_mac_dinh' => $request->gia_nhap_mac_dinh,
            'gia_ban_mac_dinh'  => $request->gia_ban_mac_dinh,
            'ton_toi_thieu'     => $request->ton_toi_thieu,
            'trang_thai'        => $request->trang_thai,
        ]);
        return response()->json([
            'status' => 1,
            'data'   => $data,
            'message' => 'Thêm sản phẩm thành công',
        ], 200);
    }

    public function update(SanPhamUpDateRequest $request)
    {
        $data = SanPham::where('id', $request->id)
            ->update([
                'ten_san_pham'      => $request->ten_san_pham,
                'hinh_anh'          => $request->hinh_anh,
                'don_vi_tinh'       => $request->don_vi_tinh,
                'quan_ly_lo'        => $request->quan_ly_lo,
                'quan_ly_serial'    => $request->quan_ly_serial,
                'thue_vat'          => $request->thue_vat,
                'gia_nhap_mac_dinh' => $request->gia_nhap_mac_dinh,
                'gia_ban_mac_dinh'  => $request->gia_ban_mac_dinh,
                'ton_toi_thieu'     => $request->ton_toi_thieu,
                'trang_thai'        => $request->trang_thai,
            ]);
        return response()->json([
            'status' => 1,
            'data'   => $data,
            'message' => 'Cập nhật sản phẩm thành công',
        ], 200);
    }

    public function delete(SanPhamDeleteRequest $request, $id)
    {
        $data = SanPham::find($id);
        if (!$data) {
            return response()->json([
                'status' => 0,
                'message' => 'Không tìm thấy sản phẩm',
            ], 404);
        }
        $data->delete();
        return response()->json([
            'status' => 1,
            'message' => 'Xóa sản phẩm thành công',
        ], 200);
    }
}
