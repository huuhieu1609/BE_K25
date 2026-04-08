<?php

namespace App\Http\Controllers;

use App\Http\Requests\ChucVuDeleteRequest;
use App\Models\ChucVu;
use App\Http\Requests\ChucVuRequest;
use App\Http\Requests\ChucVuUpDateRequest;
use Illuminate\Http\Request;

class ChucVuController extends Controller
{
    public function index()
    {
        $chucVu = ChucVu::all();
        return response()->json([
            'status' => 1,
            'data'   => $chucVu,
        ], 200);
    }

    public function create(ChucVuRequest $request)
    {
        $chucVu = ChucVu::create([
            'ten_chuc_vu'   => $request->ten_chuc_vu,
            'slug_chuc_vu'  => $request->slug_chuc_vu,
            'tinh_trang'    => $request->tinh_trang,
            'mo_ta'         => $request->mo_ta,
        ]);
        return response()->json([
            'status' => 1,
            'data'   => $chucVu,
            'message' => 'Thêm chức ' . $request->ten_chuc_vu . ' thành công',
        ], 200);
    }

    public function update(ChucVuUpDateRequest $request)
    {
        $chucVu = ChucVu::where('id', $request->id)
            ->update([
                'ten_chuc_vu'   => $request->ten_chuc_vu,
                'slug_chuc_vu'  => $request->slug_chuc_vu,
                'tinh_trang'    => $request->tinh_trang,
                'mo_ta'         => $request->mo_ta,
            ]);
        return response()->json([
            'status' => 1,
            'data'   => $chucVu,
            'message' => 'Cập nhật chức vụ ' . $request->ten_chuc_vu . ' thành công',
        ], 200);
    }

    public function delete(Request $request, $id)
    {
        $chucVu = ChucVu::find($id);
        if (!$chucVu) {
            return response()->json([
                'status' => 0,
                'message' => 'Không tìm thấy chức vụ ' . $request->ten_chuc_vu,
            ], 404);
        } else {
            $chucVu->delete();
            return response()->json([
                'status' => 1,
                'message' => 'Xóa chức vụ ' . $request->ten_chuc_vu . ' thành công',
            ], 200);
        }
    }

    public function changeStatus(Request $request)
    {
        $chucVu = ChucVu::find($request->id);

        if (!$chucVu) {
            return response()->json([
                'status' => 0,
                'message' => 'Không tìm thấy chức vụ',
            ], 404);
        }

        $chucVu->tinh_trang = $request->tinh_trang;
        $chucVu->save();

        return response()->json([
            'status' => 1,
            'data' => $chucVu,
            'message' => 'Cập nhật trạng thái chức vụ thành công',
        ], 200);
    }
}
