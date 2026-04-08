<?php

namespace App\Http\Controllers;

use App\Models\TonKho;
use App\Http\Requests\TonKhoRequest;
use App\Http\Requests\TonKhoUpDateRequest;
use App\Http\Requests\TonKhoDeleteRequest;
use Illuminate\Http\Request;

class TonKhoController extends Controller
{
    public function index()
    {
        $data = TonKho::all();
        return response()->json([
            'status' => 1,
            'data'   => $data,
        ], 200);
    }

    public function create(TonKhoRequest $request)
    {
        $data = TonKho::create([
            'id_kho'      => $request->id_kho,
            'id_san_pham' => $request->id_san_pham,
            'so_luong'    => $request->so_luong,
        ]);
        return response()->json([
            'status' => 1,
            'data'   => $data,
            'message' => 'Thêm tồn kho thành công',
        ], 200);
    }

    public function update(TonKhoUpDateRequest $request)
    {
        $data = TonKho::where('id', $request->id)
            ->update([
                'id_kho'      => $request->id_kho,
                'id_san_pham' => $request->id_san_pham,
                'so_luong'    => $request->so_luong,
            ]);
        return response()->json([
            'status' => 1,
            'data'   => $data,
            'message' => 'Cập nhật tồn kho thành công',
        ], 200);
    }

    public function delete(TonKhoDeleteRequest $request, $id)
    {
        $data = TonKho::find($id);
        if (!$data) {
            return response()->json([
                'status' => 0,
                'message' => 'Không tìm thấy tồn kho',
            ], 404);
        }
        $data->delete();
        return response()->json([
            'status' => 1,
            'message' => 'Xóa tồn kho thành công',
        ], 200);
    }
}
