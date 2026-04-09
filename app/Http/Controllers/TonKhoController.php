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
        $data = TonKho::join('khos', 'ton_khos.id_kho', '=', 'khos.id')
            ->join('san_phams', 'ton_khos.id_san_pham', '=', 'san_phams.id')
            ->select('ton_khos.*', 'khos.ten as ten_kho', 'san_phams.ten_san_pham as ten_san_pham')
            ->get();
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

    public function delete(Request $request, $id)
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

    public function changeStatus(Request $request)
    {
        $data = TonKho::where('id', $request->id)
            ->update([
                'trang_thai' => $request->trang_thai,
            ]);
        return response()->json([
            'status' => 1,
            'data'   => $data,
            'message' => 'Cập nhật trạng thái tồn kho thành công',
        ], 200);
    }
}
