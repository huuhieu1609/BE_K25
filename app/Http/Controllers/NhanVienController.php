<?php

namespace App\Http\Controllers;

use App\Http\Requests\NhanVienCreateRequest;
use App\Http\Requests\NhanVienDeleteRequest;
use App\Http\Requests\NhanVienLoginRequest;
use App\Http\Requests\NhanVienUpDateRequest;
use App\Models\NhanVien;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NhanVienController extends Controller
{
    public function index(){
        $nhanVien = NhanVien::join('chuc_vus','nhan_viens.id_chuc_vu','=','chuc_vus.id')
                             ->select('nhan_viens.*','chuc_vus.ten_chuc_vu')
                             ->get();
        return response()->json([
            'status' => 1,
            'data'   =>$nhanVien
        ], 200);
    }

    public function create(NhanVienCreateRequest $request){
        $nhanVien = NhanVien::create([
            'ho_va_ten'     => $request->ho_va_ten,
            'so_dien_thoai' => $request->so_dien_thoai,
            'email'         => $request->email,
            'password'      => bcrypt($request->password),
            'dia_chi'       => $request->dia_chi,
            'ngay_sinh'     => $request->ngay_sinh,
            'gioi_tinh'     => $request->gioi_tinh,
            'tinh_trang'    => $request->tinh_trang,
            'id_chuc_vu'    => $request->id_chuc_vu,
            'is_master'     => 0,
        ]);
        return response()->json([
            'status' => 1,
            'data'   => $nhanVien,
            'message' => 'Thêm nhân viên ' . $request->ho_va_ten . ' thành công',
        ], 200);
    }

    public function delete(Request $request, $id){
        $nhanVien = NhanVien::find($id);
        if(!$nhanVien){
            return response() ->json([
                'status' => 0,
                'message'=> 'không tìm thấy nhân viên',
            ],404);
        }
        $nhanVien->delete();
        return response()->json([
            'status' => 1,
            'message'=> 'Xóa thành công nhân viên ' . $nhanVien->ho_va_ten,
        ],200);
    }

    public function update(NhanVienUpDateRequest $request){
        $nhanVien = NhanVien::where('id', $request->id)
        ->update([
            'ho_va_ten'     => $request->ho_va_ten,
            'so_dien_thoai' => $request->so_dien_thoai,
            'email'         => $request->email,
            'password'      => bcrypt($request->password),
            'dia_chi'       => $request->dia_chi,
            'ngay_sinh'     => $request->ngay_sinh,
            'gioi_tinh'     => $request->gioi_tinh,
            'tinh_trang'    => $request->tinh_trang,
            'id_chuc_vu'    => $request->id_chuc_vu,
            'is_master'     => 0,
        ]);
        return response()->json([
            'status' => 1,
            'data'   => $nhanVien,
            'message' => 'Cập nhật nhân viên ' . $request->ho_va_ten . ' thành công',
        ], 200);
    }

    public function login(NhanVienLoginRequest $request){
        $user = Auth::guard('nhan_vien')->attempt([
            'email'=> $request->email,
            'password'=> $request->password,
        ]);

        if($user){
            $user = Auth::guard('nhan_vien')->user();
            $token = $user->createToken('auth_token')->plainTextToken;
            return response()->json([
                'status'    => 1,
                'message'   => 'Đăng nhập thành công',
                'token'     => $token,
                'data'      => $user
            ],200);
        } else {
            return response()->json([
                'status'=> 0,
                'message'=> 'Đăng nhập thất bại. Vui lòng kiểm tra lại email và mật khẩu.'
            ]) ;
        }
        return response()->json([
            'data' => $request -> validated()
        ],200);
    }

    public function checkToken(){
        $user = Auth::guard('sanctum')->user();

        if($user){
            return response()->json([
                'status'=> 1,
                'data'  => $user 
            ], 200);
        } else {
            return response()->json([
                'status'=> 0,
                'message'=> 'Token không hợp lệ hoặc đã hết hạn.'
            ],401);
        }
    }
    public function logout(Request $request){
        $user = Auth::guard('sanctum')->user();
        if($user){
            $user->currentAccessToken()->delete();
            return response()->json([
                'status'=> 1,
                'message'=> 'Đăng xuất thành công'
            ],200);
        } else {
            return response()->json([
                'status'=> 0,
                'message'=> 'Đăng xuất thất bại'
            ],401);
        }
    }
    public function logoutAll(Request $request){
        $user = Auth::guard('sanctum')->user();
        if($user){
            $user->tokens()->delete();
            return response()->json([
                'status'=> 1,
                'message'=> 'Đăng xuất tất cả các thiết bị thành công'
            ],200);
        } else {
            return response()->json([
                'status'=> 0,
                'message'=> 'Đăng xuất thất bại'
            ],401);
        }
    }
    public function changeStatus(Request $request){
        $nhanVien = NhanVien::find($request->id);
        if(!$nhanVien){
            return response()->json([
                'status'=> 0,
                'message'=> 'Không tìm thấy nhân viên'
            ],404);
        }
        $nhanVien->tinh_trang = $request->tinh_trang;
        $nhanVien->save();
        return response()->json([
            'status'=> 1,
            'message'=> 'Cập nhật trạng thái thành công'
        ],200);
    }
}
