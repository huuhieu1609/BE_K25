<?php

namespace App\Http\Controllers;

use App\Models\KhachHang;
use App\Http\Requests\KhachHangRequest;
use App\Http\Requests\KhachHangUpDateRequest;
use App\Http\Requests\KhachHangDeleteRequest;
use Illuminate\Http\Request;

class KhachHangController extends Controller
{
    public function index()
    {
        $data = KhachHang::select('id', 'ho_ten', 'so_dien_thoai', 'email', 'dia_chi', 'trang_thai')->get();
        return response()->json([
            'status' => 1,
            'data'   => $data,
        ], 200);
    }

    public function create(KhachHangRequest $request)
    {
        $data = KhachHang::create([
            'ho_ten'        => $request->ho_ten,
            'so_dien_thoai' => $request->so_dien_thoai,
            'email'         => $request->email,
            'dia_chi'       => $request->dia_chi,
            'diem_tich_luy' => $request->diem_tich_luy,
            'ghi_chu'       => $request->ghi_chu,
            'password'      => bcrypt($request->password),
            'hash_password' => \Illuminate\Support\Facades\Hash::make($request->password),
            'trang_thai'    => $request->trang_thai,
        ]);
        return response()->json([
            'status' => 1,
            'data'   => $data,
            'message' => 'Thêm khách hàng thành công',
        ], 200);
    }

    public function update(KhachHangUpDateRequest $request)
    {
        $updateData = [
            'ho_ten'        => $request->ho_ten,
            'so_dien_thoai' => $request->so_dien_thoai,
            'email'         => $request->email,
            'dia_chi'       => $request->dia_chi,
            'diem_tich_luy' => $request->diem_tich_luy,
            'ghi_chu'       => $request->ghi_chu,
            'trang_thai'    => $request->trang_thai,
        ];

        if ($request->filled('password')) {
            $updateData['password']      = bcrypt($request->password);
            $updateData['hash_password'] = \Illuminate\Support\Facades\Hash::make($request->password);
        }

        KhachHang::where('id', $request->id)->update($updateData);

        return response()->json([
            'status' => 1,
            'message' => 'Cập nhật khách hàng thành công',
        ], 200);
    }

    public function delete(Request $request, $id)
    {
        $data = KhachHang::find($id);
        if (!$data) {
            return response()->json([
                'status' => 0,
                'message' => 'Không tìm thấy khách hàng',
            ], 404);
        }
        $data->delete();
        return response()->json([
            'status' => 1,
            'message' => 'Xóa khách hàng thành công',
        ], 200);
    }
    public function changeStatus(Request $request)
    {
        $data = KhachHang::find($request->id);
        if (!$data) {
            return response()->json([
                'status' => 0,
                'message' => 'Không tìm thấy khách hàng',
            ], 404);
        }
        $data->trang_thai = $request->trang_thai;
        $data->save();
        return response()->json([
            'status' => 1,
            'message' => 'Cập nhật trạng thái khách hàng thành công',
        ], 200);
    }

    public function timKiem(Request $request)
    {
        $data = KhachHang::where('so_dien_thoai',  $request->so_dien_thoai)->first();
        if (!$data) {
            return response()->json([
                'status' => 0,
                'message' => 'Không tìm thấy khách hàng',
            ], 200);
        }
        return response()->json([
            'status' => 1,
            'data'   => $data->only(['id', 'ho_ten', 'so_dien_thoai', 'email', 'dia_chi', 'trang_thai']),
        ], 200);
    }
}
