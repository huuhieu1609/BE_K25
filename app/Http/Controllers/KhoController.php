<?php

namespace App\Http\Controllers;

use App\Models\Kho;
use App\Http\Requests\KhoRequest;
use App\Http\Requests\KhoUpDateRequest;
use App\Http\Requests\KhoDeleteRequest;
use Illuminate\Http\Request;

class KhoController extends Controller
{
    public function index()
    {
        $data = Kho::all();
        return response()->json([
            'status' => 1,
            'data'   => $data,
        ], 200);
    }

    public function create(KhoRequest $request)
    {
        $data = Kho::create([
            'ten'        => $request->ten,
            'ghi_chu'    => $request->ghi_chu,
            'tinh_trang' => $request->tinh_trang == "#" ? 1 : ($request->tinh_trang ?? 1),
        ]);
        return response()->json([
            
            'status' => 1,
            'data'   => $data,
            'message' => 'Thêm kho thành công',
        ], 200);
    }

    public function update(KhoUpDateRequest $request)
    {
        $data = Kho::where('id', $request->id)
            ->update([
                'ten'        => $request->ten,
                'ghi_chu'    => $request->ghi_chu,
                'tinh_trang' => $request->has('tinh_trang') ? ($request->tinh_trang == "#" ? 1 : $request->tinh_trang) : 1,
            ]);
        return response()->json([
            'status' => 1,
            'data'   => $data,
            'message' => 'Cập nhật kho thành công',
        ], 200);
    }

    public function delete(Request $request, $id)
    {
        $data = Kho::find($id);
        if (!$data) {
            return response()->json([
                'status' => 0,
                'message' => 'Không tìm thấy kho',
            ], 404);
        }
        $data->delete();
        return response()->json([
            'status' => 1,
            'message' => 'Xóa kho thành công',
        ], 200);
    }

    public function changeStatus(Request $request)
    {
        $data = Kho::find($request->id);
        if (!$data) {
            return response()->json([
                'status' => 0,
                'message' => 'Không tìm thấy kho',
            ], 404);
        }
        $data->tinh_trang = $request->tinh_trang;
        $data->save();
        return response()->json([
            'status' => 1,
            'message' => 'Cập nhật trạng thái kho thành công',
        ], 200);
    }
}
