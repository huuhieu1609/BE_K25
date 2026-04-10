<?php

namespace App\Http\Controllers;

use App\Http\Requests\PhieuNhapRequest;
use App\Http\Requests\PhieuNhapUpDateRequest;
use App\Models\PhieuNhap;
use App\Models\ChiTietPhieuNhap;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PhieuNhapController extends Controller
{
    public function index()
    {
        $phieuNhaps = PhieuNhap::join('khos', 'phieu_nhaps.id_kho', '=', 'khos.id')
            ->join('nha_cung_caps', 'phieu_nhaps.id_nha_cung_cap', '=', 'nha_cung_caps.id')
            ->join('nhan_viens', 'phieu_nhaps.id_nhan_vien', '=', 'nhan_viens.id')
            ->select(
                'phieu_nhaps.*',
                'khos.ten as ten_kho',
                'nha_cung_caps.ten as ten_nha_cung_cap',
                'nhan_viens.ho_va_ten as ten_nhan_vien'
            )
            ->get();

        foreach ($phieuNhaps as $phieu) {
            $chiTiet = \App\Models\ChiTietPhieuNhap::where('id_phieu_nhap', $phieu->id)
                ->join('san_phams', 'chi_tiet_phieu_nhaps.id_san_pham', '=', 'san_phams.id')
                ->select('chi_tiet_phieu_nhaps.so_luong', 'san_phams.ten_san_pham')
                ->get();
            
            $tenSanPhams = [];
            $tongSoLuong = 0;
            foreach ($chiTiet as $ct) {
                $tenSanPhams[] = $ct->ten_san_pham;
                $tongSoLuong += $ct->so_luong;
            }
            
            $phieu->danh_sach_san_pham = implode(', ', $tenSanPhams);
            $phieu->tong_so_luong_san_pham = $tongSoLuong;
            $phieu->don_gia = 0;
        }

        return response()->json([
            'status' => 1,
            'data'   => $phieuNhaps,
        ], 200);
    }

    public function chiTietPhieuNhap($id)
    {
        $phieuNhap = PhieuNhap::leftJoin('khos', 'phieu_nhaps.id_kho', '=', 'khos.id')
            ->leftJoin('nha_cung_caps', 'phieu_nhaps.id_nha_cung_cap', '=', 'nha_cung_caps.id')
            ->leftJoin('nhan_viens', 'phieu_nhaps.id_nhan_vien', '=', 'nhan_viens.id')
            ->select(
                'phieu_nhaps.*',
                'khos.ten as ten_kho',
                'nha_cung_caps.ten as ten_nha_cung_cap',
                'nhan_viens.ho_va_ten as ten_nhan_vien'
            )
            ->where('phieu_nhaps.id', $id)
            ->first();

        if (!$phieuNhap) {
            return response()->json([
                'status' => 0,
                'message' => 'Không tìm thấy phiếu nhập',
            ], 404);
        }

        $chiTiet = ChiTietPhieuNhap::join('san_phams', 'chi_tiet_phieu_nhaps.id_san_pham', '=', 'san_phams.id')
            ->select(
                'chi_tiet_phieu_nhaps.*',
                'san_phams.id as san_pham_id',
                'san_phams.ten_san_pham as san_pham_ten'
            )
            ->where('chi_tiet_phieu_nhaps.id_phieu_nhap', $id)
            ->orderBy('chi_tiet_phieu_nhaps.id')
            ->get();

        $phieuNhapDayDu = [
            'id' => $phieuNhap->id,
            'id_kho' => $phieuNhap->id_kho,
            'id_nha_cung_cap' => $phieuNhap->id_nha_cung_cap,
            'id_nhan_vien' => $phieuNhap->id_nhan_vien,
            'ma_phieu' => $phieuNhap->ma_phieu,
            'ngay_nhap' => $phieuNhap->ngay_nhap,
            'tong_tien_hang' => $phieuNhap->tong_tien_hang,
            'chiet_khau' => $phieuNhap->chiet_khau,
            'thue_vat' => $phieuNhap->thue_vat,
            'tong_thanh_toan' => $phieuNhap->tong_thanh_toan,
            'da_thanh_toan' => $phieuNhap->da_thanh_toan,
            'con_no' => $phieuNhap->con_no,
            'trang_thai' => $phieuNhap->trang_thai,
            'ghi_chu' => $phieuNhap->ghi_chu,
            'created_at' => $phieuNhap->created_at,
            'updated_at' => $phieuNhap->updated_at,
        ];

        return response()->json([
            'status' => 1,
            'data'   => [
                'phieu_nhap' => $phieuNhapDayDu,
                'kho' => [
                    'id' => $phieuNhap->id_kho,
                    'ten' => $phieuNhap->ten_kho,
                ],
                'nha_cung_cap' => [
                    'id' => $phieuNhap->id_nha_cung_cap,
                    'ten' => $phieuNhap->ten_nha_cung_cap,
                ],
                'nhan_vien' => [
                    'id' => $phieuNhap->id_nhan_vien,
                    'ten' => $phieuNhap->ten_nhan_vien,
                ],
                'chi_tiet' => $chiTiet,
            ],
        ], 200);
    }




    public function create(PhieuNhapRequest $request)
    {
        $phieuNhap = PhieuNhap::create([
            'id_kho' => $request->id_kho,
            'id_nha_cung_cap' => $request->id_nha_cung_cap,
            'id_nhan_vien' => $request->id_nhan_vien,
            'ma_phieu' => $request->ma_phieu,
            'ngay_nhap' => $request->ngay_nhap,
            'tong_tien_hang' => 0,
            'chiet_khau' => $request->chiet_khau ?? 0,
            'thue_vat' => $request->thue_vat ?? 0,
            'tong_thanh_toan' => 0,
            'da_thanh_toan' => $request->da_thanh_toan ?? 0,
            'con_no' => 0,
            'trang_thai' => $request->trang_thai ?? 1,
            'ghi_chu' => $request->ghi_chu ?? null,
        ]);

        $tongTienHang = 0;

        foreach ($request->chi_tiet as $item) {
            $thanhTien = $item['so_luong'] * $item['don_gia'];

            ChiTietPhieuNhap::create([
                'id_phieu_nhap' => $phieuNhap->id,
                'id_san_pham' => $item['id_san_pham'],
                'id_lo_hang' => $item['id_lo_hang'] ?? null,
                'so_luong' => $item['so_luong'],
                'don_gia' => $item['don_gia'],
                'chiet_khau' => $item['chiet_khau'] ?? 0,
                'thue_vat' => $item['thue_vat'] ?? 0,
                'thanh_tien' => $thanhTien,
                'ghi_chu' => $item['ghi_chu'] ?? null,
            ]);

            $tongTienHang += $thanhTien;
        }

        $tongThanhToan = $tongTienHang
            - $phieuNhap->chiet_khau
            + $phieuNhap->thue_vat;

        $phieuNhap->update([
            'tong_tien_hang' => $tongTienHang,
            'tong_thanh_toan' => $tongThanhToan,
            'con_no' => $tongThanhToan - $phieuNhap->da_thanh_toan,
        ]);

        return response()->json([
            'status' => 1,
            'data' => ['id' => $phieuNhap->id],
            'message' => 'Thêm phiếu nhập thành công',
        ], 200);
    }

    public function update(PhieuNhapUpDateRequest $request, $id)
    {
        $phieuNhap = PhieuNhap::find($id);

        if (!$phieuNhap) {
            return response()->json([
                'status' => 0,
                'message' => 'Không tìm thấy phiếu nhập',
            ], 404);
        }

        $phieuNhap->update([
            'id_kho' => $request->id_kho,
            'id_nha_cung_cap' => $request->id_nha_cung_cap,
            'id_nhan_vien' => $request->id_nhan_vien,
            'ma_phieu' => $request->ma_phieu,
            'ngay_nhap' => $request->ngay_nhap,
            'chiet_khau' => $request->chiet_khau ?? 0,
            'thue_vat' => $request->thue_vat ?? 0,
            'da_thanh_toan' => $request->da_thanh_toan ?? 0,
            'trang_thai' => $request->trang_thai ?? 1,
            'ghi_chu' => $request->ghi_chu ?? null,
        ]);

        ChiTietPhieuNhap::where('id_phieu_nhap', $id)->delete();

        $tongTienHang = 0;
        foreach ($request->chi_tiet as $item) {
            $thanhTien = $item['so_luong'] * $item['don_gia'];

            ChiTietPhieuNhap::create([
                'id_phieu_nhap' => $id,
                'id_san_pham' => $item['id_san_pham'],
                'id_lo_hang' => $item['id_lo_hang'] ?? null,
                'so_luong' => $item['so_luong'],
                'don_gia' => $item['don_gia'],
                'chiet_khau' => $item['chiet_khau'] ?? 0,
                'thue_vat' => $item['thue_vat'] ?? 0,
                'thanh_tien' => $thanhTien,
                'ghi_chu' => $item['ghi_chu'] ?? null,
            ]);

            $tongTienHang += $thanhTien;
        }


        $tongThanhToan = $tongTienHang
            - $phieuNhap->chiet_khau
            + $phieuNhap->thue_vat;

        $phieuNhap->update([
            'tong_tien_hang' => $tongTienHang,
            'tong_thanh_toan' => $tongThanhToan,
            'con_no' => $tongThanhToan - $phieuNhap->da_thanh_toan,
        ]);

        return response()->json([
            'status' => 1,
            'data' => ['id' => $id],
            'message' => 'Cập nhật phiếu nhập thành công',
        ], 200);
    }

    public function delete(Request $request, $id)
    {
        $data = PhieuNhap::find($id);

        if (!$data) {
            return response()->json([
                'status' => 0,
                'message' => 'Không tìm thấy phiếu nhập',
            ], 404);
        }

        DB::transaction(function () use ($id, $data) {
            DB::table('chi_tiet_phieu_nhaps')->where('id_phieu_nhap', $id)->delete();
            $data->delete();
        });

        return response()->json([
            'status' => 1,
            'message' => 'Xóa phiếu nhập thành công',
        ], 200);
    }
}
