<?php

namespace App\Http\Controllers;

use App\Models\KhuyenMaiSanPham;
use App\Http\Requests\KhuyenMaiSanPhamRequest;
use App\Http\Requests\KhuyenMaiSanPhamUpDateRequest;
use App\Http\Requests\KhuyenMaiSanPhamDeleteRequest;
use Illuminate\Http\Request;

class KhuyenMaiSanPhamController extends Controller
{
    public function index()
    {
        $data = KhuyenMaiSanPham::join('khuyen_mais', 'khuyen_mai_san_phams.id_khuyen_mai', '=', 'khuyen_mais.id')
            ->join('san_phams', 'khuyen_mai_san_phams.id_san_pham', '=', 'san_phams.id')
            ->select('khuyen_mai_san_phams.*', 'khuyen_mais.ten as ten_khuyen_mai', 'san_phams.ten_san_pham')
            ->get();
        return response()->json([
            'status' => 1,
            'data'   => $data,
        ], 200);
    }

    public function create(KhuyenMaiSanPhamRequest $request)
    {
        $data = KhuyenMaiSanPham::create([
            'id_khuyen_mai' => $request->id_khuyen_mai,
            'id_san_pham'   => $request->id_san_pham,
        ]);
        return response()->json([
            'status' => 1,
            'data'   => $data,
            'message' => 'Thêm khuyến mãi sản phẩm thành công',
        ], 200);
    }

    public function update(KhuyenMaiSanPhamUpDateRequest $request)
    {
        $data = KhuyenMaiSanPham::where('id', $request->id)
            ->update([
                'id_khuyen_mai' => $request->id_khuyen_mai,
                'id_san_pham'   => $request->id_san_pham,
            ]);
        return response()->json([
            'status' => 1,
            'data'   => $data,
            'message' => 'Cập nhật khuyến mãi sản phẩm thành công',
        ], 200);
    }

    public function delete(KhuyenMaiSanPhamDeleteRequest $request, $id)
    {
        $data = KhuyenMaiSanPham::find($id);
        if (!$data) {
            return response()->json([
                'status' => 0,
                'message' => 'Không tìm thấy khuyến mãi sản phẩm',
            ], 404);
        }
        $data->delete();
        return response()->json([
            'status' => 1,
            'message' => 'Xóa khuyến mãi sản phẩm thành công',
        ], 200);
    }

    public function changeStatus(Request $request)
    {
        $data = KhuyenMaiSanPham::where('id', $request->id)
            ->update([
                'tinh_trang' => $request->tinh_trang,
            ]);
        return response()->json([
            'status' => 1,
            'data'   => $data,
            'message' => 'Cập nhật tình trạng khuyến mãi sản phẩm thành công',
        ], 200);
    }
}
