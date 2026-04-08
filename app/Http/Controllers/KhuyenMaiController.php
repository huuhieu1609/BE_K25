<?php

namespace App\Http\Controllers;

use App\Models\KhuyenMai;
use App\Http\Requests\KhuyenMaiRequest;
use App\Http\Requests\KhuyenMaiUpDateRequest;
use App\Http\Requests\KhuyenMaiDeleteRequest;
use Illuminate\Http\Request;

class KhuyenMaiController extends Controller
{
    public function index()
    {
        $data = KhuyenMai::all();
        return response()->json([
            'status' => 1,
            'data'   => $data,
        ], 200);
    }

    public function create(KhuyenMaiRequest $request)
    {
        $data = KhuyenMai::create([
            'ma_code'             => $request->ma_code,
            'ten'                 => $request->ten,
            'kieu'                => $request->kieu,
            'gia_tri'             => $request->gia_tri,
            'tu_ngay'             => $request->tu_ngay,
            'den_ngay'            => $request->den_ngay,
            'dieu_kien_toi_thieu' => $request->dieu_kien_toi_thieu,
            'trang_thai'          => $request->trang_thai,
        ]);
        return response()->json([
            'status' => 1,
            'data'   => $data,
            'message' => 'Thêm khuyến mãi thành công',
        ], 200);
    }

    public function update(KhuyenMaiUpDateRequest $request)
    {
        $data = KhuyenMai::where('id', $request->id)
            ->update([
                'ma_code'             => $request->ma_code,
                'ten'                 => $request->ten,
                'kieu'                => $request->kieu,
                'gia_tri'             => $request->gia_tri,
                'tu_ngay'             => $request->tu_ngay,
                'den_ngay'            => $request->den_ngay,
                'dieu_kien_toi_thieu' => $request->dieu_kien_toi_thieu,
                'trang_thai'          => $request->trang_thai,
            ]);
        return response()->json([
            'status' => 1,
            'data'   => $data,
            'message' => 'Cập nhật khuyến mãi thành công',
        ], 200);
    }

    public function delete(Request $request, $id)
    {
        $data = KhuyenMai::find($id);
        if (!$data) {
            return response()->json([
                'status' => 0,
                'message' => 'Không tìm thấy khuyến mãi',
            ], 404);
        }
        $data->delete();
        return response()->json([
            'status' => 1,
            'message' => 'Xóa khuyến mãi thành công',
        ], 200);
    }
    public function changestatus(Request $request)
    {
        $data = KhuyenMai::find($request->id);
        if (!$data) {
            return response()->json([
                'status' => 0,
                'message' => 'Không tìm thấy khuyến mãi',
            ], 404);
        }
        $data->trang_thai = $request->trang_thai;
        $data->save();
        return response()->json([
            'status' => 1,
            'message' => 'Thay đổi trạng thái khuyến mãi thành công',
        ], 200);
    }
}
