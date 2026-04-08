<?php

namespace App\Http\Controllers;

use App\Models\HoaDon;
use App\Models\ChiTietHoaDon;
use App\Http\Requests\HoaDonRequest;
use App\Http\Requests\HoaDonUpDateRequest;
use App\Http\Requests\HoaDonDeleteRequest;
use Illuminate\Http\Request;

class HoaDonController extends Controller
{
    public function index()
    {
        $data = HoaDon::all();
        return response()->json([
            'status' => 1,
            'data'   => $data,
        ], 200);
    }

    public function create(HoaDonRequest $request)
    {
        $data = HoaDon::create([
            'id_ca_lam_viec'  => $request->id_ca_lam_viec,
            'id_nhan_vien'    => $request->id_nhan_vien,
            'id_khach_hang'   => $request->id_khach_hang,
            'ma_hoa_don'      => $request->ma_hoa_don,
            'ngay_ban'        => $request->ngay_ban,
            'tong_tien_hang'  => $request->tong_tien_hang,
            'giam_gia'        => $request->giam_gia,
            'thue_vat'        => $request->thue_vat,
            'tong_thanh_toan' => $request->tong_thanh_toan,
            'loai_thanh_toan' => $request->loai_thanh_toan,
            'is_thanh_toan'   => $request->is_thanh_toan,
            'trang_thai'      => $request->trang_thai,
            'ghi_chu'         => $request->ghi_chu,
        ]);
        return response()->json([
            'status' => 1,
            'data'   => $data,
            'message' => 'Thêm hóa đơn thành công',
        ], 200);
    }

    public function update(HoaDonUpDateRequest $request)
    {
        $data = HoaDon::where('id', $request->id)
            ->update([
                'id_ca_lam_viec'  => $request->id_ca_lam_viec,
                'id_nhan_vien'    => $request->id_nhan_vien,
                'id_khach_hang'   => $request->id_khach_hang,
                'ma_hoa_don'      => $request->ma_hoa_don,
                'ngay_ban'        => $request->ngay_ban,
                'tong_tien_hang'  => $request->tong_tien_hang,
                'giam_gia'        => $request->giam_gia,
                'thue_vat'        => $request->thue_vat,
                'tong_thanh_toan' => $request->tong_thanh_toan,
                'loai_thanh_toan' => $request->loai_thanh_toan,
                'is_thanh_toan'   => $request->is_thanh_toan,
                'trang_thai'      => $request->trang_thai,
                'ghi_chu'         => $request->ghi_chu,
            ]);
        return response()->json([
            'status' => 1,
            'data'   => $data,
            'message' => 'Cập nhật hóa đơn thành công',
        ], 200);
    }

    public function delete(HoaDonDeleteRequest $request, $id)
    {
        $data = HoaDon::find($id);
        if (!$data) {
            return response()->json([
                'status' => 0,
                'message' => 'Không tìm thấy hóa đơn',
            ], 404);
        }
        
        ChiTietHoaDon::where('id_hoa_don', $id)->delete();
        
        $data->delete();
        return response()->json([
            'status' => 1,
            'message' => 'Xóa hóa đơn thành công',
        ], 200);
    }
}
