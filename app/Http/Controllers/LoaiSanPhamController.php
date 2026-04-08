<?php

namespace App\Http\Controllers;

use App\Models\LoaiSanPham;
use Illuminate\Http\Request;

class LoaiSanPhamController extends Controller
{
    public function index()
    {
        $data = LoaiSanPham::all();
        return response()->json([
            'status' => 1,
            'data'   => $data,
        ], 200);
    }
    public function create(Request $request)
    {
        $data = LoaiSanPham::create([
            'ten' => $request->ten,
            'mo_ta' => $request->mo_ta,
            'trang_thai' => $request->trang_thai,
        ]);
        return response()->json([
            'status' => 1,
            'data'   => $data,
            'message' => 'Thêm loại sản phẩm thành công',
        ], 200);
    }
    public function update(Request $request)
    {
        $data = LoaiSanPham::where('id', $request->id)
            ->update([
                'ten' => $request->ten,
                'mo_ta' => $request->mo_ta,
                'trang_thai' => $request->trang_thai,
            ]);
        return response()->json([
            'status' => 1,
            'data'   => $data,
            'message' => 'Cập nhật loại sản phẩm thành công',
        ], 200);
    }
    public function delete(Request $request, $id)
    {
        $data = LoaiSanPham::find($id);
        if (!$data) {
            return response()->json([
                'status' => 0,
                'message' => 'Không tìm thấy loại sản phẩm',
            ], 404);
        }
        $data->delete();
        return response()->json([
            'status' => 1,
            'message' => 'Xóa loại sản phẩm thành công',
        ], 200);
    }
    public function changeStatus(Request $request)
    {
        $data = LoaiSanPham::where('id', $request->id)
            ->update([
                'trang_thai' => $request->trang_thai,
            ]);
        return response()->json([
            'status' => 1,
            'data'   => $data,
            'message' => 'Cập nhật trạng thái loại sản phẩm thành công',
        ], 200);
    }
}
