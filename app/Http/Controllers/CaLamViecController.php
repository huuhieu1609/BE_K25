<?php

namespace App\Http\Controllers;

use App\Models\CaLamViec;
use App\Http\Requests\CaLamViecRequest;
use App\Http\Requests\CaLamViecUpDateRequest;
use App\Http\Requests\CaLamViecDeleteRequest;
use Illuminate\Http\Request;

class CaLamViecController extends Controller
{
    public function index()
    {
        $data = CaLamViec::all();
        return response()->json([
            'status' => 1,
            'data'   => $data,
        ], 200);
    }

    public function create(CaLamViecRequest $request)
    {
        $data = CaLamViec::create([
            'nhan_vien_id' => $request->nhan_vien_id,
            'gio_mo'       => $request->gio_mo ? \Carbon\Carbon::parse($request->gio_mo)->toDateTimeString() : null,
            'gio_dong'     => $request->gio_dong ? \Carbon\Carbon::parse($request->gio_dong)->toDateTimeString() : null,
            'tien_dau_ca'  => $request->tien_dau_ca,
            'tien_ket_ca'  => $request->tien_ket_ca,
            'chenh_lech'   => $request->chenh_lech,
            'ghi_chu'      => $request->ghi_chu,
            'trang_thai'   => $request->trang_thai,
        ]);
        return response()->json([
            'status' => 1,
            'data'   => $data,
            'message' => 'Mở ca làm việc thành công',
        ], 200);
    }

    public function update(CaLamViecUpDateRequest $request)
    {
        $data = CaLamViec::where('id', $request->id)
            ->update([
                'nhan_vien_id' => $request->nhan_vien_id,
                'gio_mo'       => $request->gio_mo ? \Carbon\Carbon::parse($request->gio_mo)->toDateTimeString() : null,
                'gio_dong'     => $request->gio_dong ? \Carbon\Carbon::parse($request->gio_dong)->toDateTimeString() : null,
                'tien_dau_ca'  => $request->tien_dau_ca,
                'tien_ket_ca'  => $request->tien_ket_ca,
                'chenh_lech'   => $request->chenh_lech,
                'ghi_chu'      => $request->ghi_chu,
                'trang_thai'   => $request->trang_thai,
            ]);
        return response()->json([
            'status' => 1,
            'data'   => $data,
            'message' => 'Cập nhật ca làm việc thành công',
        ], 200);
    }

    public function delete(CaLamViecDeleteRequest $request, $id)
    {
        $data = CaLamViec::find($id);
        if (!$data) {
            return response()->json([
                'status' => 0,
                'message' => 'Không tìm thấy ca làm việc',
            ], 404);
        }
        $data->delete();
        return response()->json([
            'status' => 1,
            'message' => 'Xóa ca làm việc thành công',
        ], 200);
    }
}
