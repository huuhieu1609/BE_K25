<?php

namespace App\Http\Controllers;

use App\Models\CongNoNcc;
use App\Http\Requests\CongNoNccRequest;
use App\Http\Requests\CongNoNccUpDateRequest;
use App\Http\Requests\CongNoNccDeleteRequest;
use Illuminate\Http\Request;

class CongNoNccController extends Controller
{
    public function index()
    {
        $data = CongNoNcc::all();
        return response()->json([
            'status' => 1,
            'data'   => $data,
        ], 200);
    }

    public function create(CongNoNccRequest $request)
    {
        $data = CongNoNcc::create([
            'id_nha_cung_cap' => $request->id_nha_cung_cap,
            'id_phieu_nhap'   => $request->id_phieu_nhap,
            'tong_no'         => $request->tong_no,
            'da_tra'          => $request->da_tra,
            'con_no'          => $request->con_no,
            'han_thanh_toan'  => $request->han_thanh_toan,
        ]);
        return response()->json([
            'status' => 1,
            'data'   => $data,
            'message' => 'Thêm công nợ NCC thành công',
        ], 200);
    }

    public function update(CongNoNccUpDateRequest $request)
    {
        $data = CongNoNcc::where('id', $request->id)
            ->update([
                'id_nha_cung_cap' => $request->id_nha_cung_cap,
                'id_phieu_nhap'   => $request->id_phieu_nhap,
                'tong_no'         => $request->tong_no,
                'da_tra'          => $request->da_tra,
                'con_no'          => $request->con_no,
                'han_thanh_toan'  => $request->han_thanh_toan,
            ]);
        return response()->json([
            'status' => 1,
            'data'   => $data,
            'message' => 'Cập nhật công nợ NCC thành công',
        ], 200);
    }

    public function delete(CongNoNccDeleteRequest $request, $id)
    {
        $data = CongNoNcc::find($id);
        if (!$data) {
            return response()->json([
                'status' => 0,
                'message' => 'Không tìm thấy công nợ NCC',
            ], 404);
        }
        $data->delete();
        return response()->json([
            'status' => 1,
            'message' => 'Xóa công nợ NCC thành công',
        ], 200);
    }
}
