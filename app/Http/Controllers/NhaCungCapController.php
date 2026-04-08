<?php

namespace App\Http\Controllers;

use App\Models\NhaCungCap;
use App\Http\Requests\NhaCungCapRequest;
use App\Http\Requests\NhaCungCapUpDateRequest;
use App\Http\Requests\NhaCungCapDeleteRequest;
use Illuminate\Http\Request;

class NhaCungCapController extends Controller
{
    public function index()
    {
        $data = NhaCungCap::all();
        return response()->json([
            'status' => 1,
            'data'   => $data,
        ], 200);
    }

    public function create(NhaCungCapRequest $request)
    {
        $data = NhaCungCap::create([
            'ten'           => $request->ten,
            'so_dien_thoai' => $request->so_dien_thoai,
            'email'         => $request->email,
            'dia_chi'       => $request->dia_chi,
            'ma_so_thue'    => $request->ma_so_thue,
            'ghi_chu'       => $request->ghi_chu,
            'tinh_trang'    => $request->tinh_trang == "#" ? 1 : ($request->tinh_trang ?? 1),
        ]);
        return response()->json([
            'status' => 1,
            'data'   => $data,
            'message' => 'Thêm nhà cung cấp thành công',
        ], 200);
    }

    public function update(NhaCungCapUpDateRequest $request)
    {
        $data = NhaCungCap::where('id', $request->id)
            ->update([
                'ten'           => $request->ten,
                'so_dien_thoai' => $request->so_dien_thoai,
                'email'         => $request->email,
                'dia_chi'       => $request->dia_chi,
                'ma_so_thue'    => $request->ma_so_thue,
                'ghi_chu'       => $request->ghi_chu,
                'tinh_trang'    => $request->has('tinh_trang') ? ($request->tinh_trang == "#" ? 1 : $request->tinh_trang) : 1,
            ]);
        return response()->json([
            'status' => 1,
            'data'   => $data,
            'message' => 'Cập nhật nhà cung cấp thành công',
        ], 200);
    }

    public function delete(Request $request, $id)
    {
        $data = NhaCungCap::find($id);
        if (!$data) {
            return response()->json([
                'status' => 0,
                'message' => 'Không tìm thấy nhà cung cấp',
            ], 404);
        }
        $data->delete();
        return response()->json([
            'status' => 1,
            'message' => 'Xóa nhà cung cấp thành công',
        ], 200);
    }

    public function changeStatus(Request $request)
    {
        $data = NhaCungCap::find($request->id);
        if (!$data) {
            return response()->json([
                'status' => 0,
                'message' => 'Không tìm thấy nhà cung cấp',
            ], 404);
        }
        $data->tinh_trang = $request->tinh_trang;
        $data->save();
        return response()->json([
            'status' => 1,
            'message' => 'Thay đổi trạng thái nhà cung cấp thành công',
        ], 200);
    }
}
