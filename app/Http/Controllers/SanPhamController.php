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
        $data = SanPham::join('loai_san_phams', 'san_phams.id_loai_san_pham', '=', 'loai_san_phams.id')
            ->select('san_phams.*', 'loai_san_phams.ten')
            ->get();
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
            'id_loai_san_pham'  => $request->id_loai_san_pham,
            'mo_ta'             => $request->mo_ta,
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
                'id_loai_san_pham'  => $request->id_loai_san_pham,
                'mo_ta'             => $request->mo_ta,
            ]);
        return response()->json([
            'status' => 1,
            'data'   => $data,
            'message' => 'Cập nhật sản phẩm thành công',
        ], 200);
    }

    public function delete(Request  $request, $id)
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

    public function changeStatus(Request $request)
    {
        $data = SanPham::where('id', $request->id)
            ->update([
                'trang_thai' => $request->trang_thai,
            ]);
        return response()->json([
            'status' => 1,
            'data'   => $data,
            'message' => 'Cập nhật trạng thái sản phẩm thành công',
        ], 200);
    }
}
