<?php

namespace App\Http\Controllers;

use App\Models\SanPham;
use App\Http\Requests\SanPhamRequest;
use App\Http\Requests\SanPhamUpDateRequest;
use App\Http\Requests\SanPhamDeleteRequest;
use App\Models\TonKho;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SanPhamController extends Controller
{
    public function index()
    {
        $data = SanPham::join('loai_san_phams', 'san_phams.id_loai_san_pham', '=', 'loai_san_phams.id')
            ->join('ton_khos', 'san_phams.id', '=', 'ton_khos.id_san_pham')
            ->join('khos', 'ton_khos.id_kho', '=', 'khos.id')
            ->select('san_phams.*', 'loai_san_phams.ten', 'khos.ten as ten_kho', 'ton_khos.so_luong', 'ton_khos.id_kho')
            ->get()
            ->unique('id')
            ->values();


        return response()->json([
            'status' => 1,
            'data'   => $data,
        ], 200);
    }

    public function create(SanPhamRequest $request)
    {

        $sanPham = SanPham::create([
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

        TonKho::create([
            'id_kho' => $request->id_kho,
            'id_san_pham' => $sanPham->id,
            'so_luong' => 0,
            'trang_thai' => 1,
        ]);



        return response()->json([
            'status' => 1,
            'data'   => $sanPham,
            'message' => 'Thêm sản phẩm thành công',
        ], 200);
    }

    public function update(SanPhamUpDateRequest $request)
    {

        $sanPham = SanPham::where('id', $request->id)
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

        $tonKho = TonKho::where('id_san_pham', $request->id)->first();

        if ($tonKho) {
            $tonKho->update([
                'id_kho' => $request->id_kho,
            ]);
        } else {
            TonKho::create([
                'id_kho' => $request->id_kho,
                'id_san_pham' => $request->id,
                'so_luong' => 0,
                'trang_thai' => 1,
            ]);
        }


        return response()->json([
            'status' => 1,
            'data'   => $sanPham,
            'message' => 'Cập nhật sản phẩm thành công',
        ], 200);
    }

    public function delete(Request  $request, $id)
    {
        $data = SanPham::find($id);

        if (!$data) {
            return response()->json([
                'status' => 0,
                'message' => 'Sản phẩm không tồn tại',
            ], 404);
        }
        TonKho::where('id_san_pham', $id)->delete();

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
