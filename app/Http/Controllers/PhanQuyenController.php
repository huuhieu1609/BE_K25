<?php

namespace App\Http\Controllers;

use App\Models\PhanQuyen;
use App\Http\Requests\PhanQuyenRequest;
use App\Http\Requests\PhanQuyenUpDateRequest;
use App\Http\Requests\PhanQuyenDeleteRequest;
use Illuminate\Http\Request;

class PhanQuyenController extends Controller
{
    public function index()
    {
        $data = PhanQuyen::all();
        return response()->json([
            'status' => 1,
            'data'   => $data,
        ], 200);
    }

    public function create(PhanQuyenRequest $request)
    {
        $data = PhanQuyen::create([
            'id_chuc_vu'   => $request->id_chuc_vu,
            'id_chuc_nang' => $request->id_chuc_nang,
        ]);
        return response()->json([
            'status' => 1,
            'data'   => $data,
            'message' => 'Phân quyền thành công',
        ], 200);
    }

    public function update(PhanQuyenUpDateRequest $request)
    {
        $data = PhanQuyen::where('id', $request->id)
            ->update([
                'id_chuc_vu'   => $request->id_chuc_vu,
                'id_chuc_nang' => $request->id_chuc_nang,
            ]);
        return response()->json([
            'status' => 1,
            'data'   => $data,
            'message' => 'Cập nhật phân quyền thành công',
        ], 200);
    }

    public function delete(PhanQuyenDeleteRequest $request, $id)
    {
        $data = PhanQuyen::find($id);
        if (!$data) {
            return response()->json([
                'status' => 0,
                'message' => 'Không tìm thấy phân quyền',
            ], 404);
        }
        $data->delete();
        return response()->json([
            'status' => 1,
            'message' => 'Xóa phân quyền thành công',
        ], 200);
    }
}
