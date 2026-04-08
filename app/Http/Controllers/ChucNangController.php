<?php

namespace App\Http\Controllers;

use App\Models\ChucNang;
use App\Http\Requests\ChucNangRequest;
use App\Http\Requests\ChucNangUpDateRequest;
use Illuminate\Http\Request;

class ChucNangController extends Controller
{
    public function index()
    {
        $data = ChucNang::all();
        return response()->json([
            'status' => 1,
            'data'   => $data,
        ], 200);
    }

    public function create(ChucNangRequest $request)
    {
        $data = ChucNang::create([
            'ten_chuc_nang'    => $request->ten_chuc_nang,
            'url_chuc_nang'    => $request->url_chuc_nang,
            'method_chuc_nang' => $request->method_chuc_nang,
            'mo_ta_chuc_nang'  => $request->mo_ta_chuc_nang,
            'tinh_trang'       => $request->tinh_trang,
        ]);
        return response()->json([
            'status' => 1,
            'data'   => $data,
            'message' => 'Thêm chức năng thành công',
        ], 200);
    }

    public function update(ChucNangUpDateRequest $request)
    {
        $data = ChucNang::where('id', $request->id)
            ->update([
                'ten_chuc_nang'    => $request->ten_chuc_nang,
                'url_chuc_nang'    => $request->url_chuc_nang,
                'method_chuc_nang' => $request->method_chuc_nang,
                'mo_ta_chuc_nang'  => $request->mo_ta_chuc_nang,
                'tinh_trang'       => $request->tinh_trang,
            ]);
        return response()->json([
            'status' => 1,
            'data'   => $data,
            'message' => 'Cập nhật chức năng thành công',
        ], 200);
    }

    public function delete(Request $request, $id)
    {
        $data = ChucNang::find($id);
        if (!$data) {
            return response()->json([
                'status' => 0,
                'message' => 'Không tìm thấy chức năng',
            ], 404);
        }
        $data->delete();
        return response()->json([
            'status' => 1,
            'message' => 'Xóa chức năng thành công',
        ], 200);
    }

    public function changeStatus(Request $request)
    {
        $data = ChucNang::find($request->id);

        if (!$data) {
            return response()->json([
                'status' => 0,
                'message' => 'Không tìm thấy chức năng',
            ], 404);
        }

        $data->tinh_trang = $request->tinh_trang;
        $data->save();

        return response()->json([
            'status' => 1,
            'data' => $data,
            'message' => 'Cập nhật trạng thái chức năng thành công',
        ], 200);
    }
}
