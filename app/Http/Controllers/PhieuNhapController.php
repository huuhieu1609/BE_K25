<?php

namespace App\Http\Controllers;

use App\Http\Requests\PhieuNhapRequest;
use App\Http\Requests\PhieuNhapUpDateRequest;
use App\Models\ChiTietPhieuNhap;
use App\Models\PhieuNhap;
use App\Models\SanPham;
use App\Models\TonKho;
use Illuminate\Http\Request;

class PhieuNhapController extends Controller
{
    public function index()
    {
        $data = PhieuNhap::leftJoin('nha_cung_caps', 'phieu_nhaps.id_nha_cung_cap', '=', 'nha_cung_caps.id')
            ->leftJoin('khos', 'phieu_nhaps.id_kho', '=', 'khos.id')
            ->leftJoin('nhan_viens', 'phieu_nhaps.id_nhan_vien', '=', 'nhan_viens.id')
            ->leftJoin('chi_tiet_phieu_nhaps', 'phieu_nhaps.id', '=', 'chi_tiet_phieu_nhaps.id_phieu_nhap')
            ->leftJoin('san_phams', 'chi_tiet_phieu_nhaps.id_san_pham', '=', 'san_phams.id')
            ->select(
                'phieu_nhaps.*',
                'nha_cung_caps.ten as ten_nha_cung_cap',
                'khos.ten as ten_kho',
                'nhan_viens.ho_va_ten as ten_nhan_vien',
                'san_phams.ten_san_pham',
                'chi_tiet_phieu_nhaps.so_luong'
            )
            ->get();

        return response()->json([
            'status' => 1,
            'data' => $data,
        ], 200);
    }

    public function chiTietPhieuNhap($id)
    {
        $phieuNhap = PhieuNhap::leftJoin('nha_cung_caps', 'phieu_nhaps.id_nha_cung_cap', '=', 'nha_cung_caps.id')
            ->leftJoin('khos', 'phieu_nhaps.id_kho', '=', 'khos.id')
            ->leftJoin('nhan_viens', 'phieu_nhaps.id_nhan_vien', '=', 'nhan_viens.id')
            ->where('phieu_nhaps.id', $id)
            ->select(
                'phieu_nhaps.*',
                'nha_cung_caps.ten as ten_nha_cung_cap',
                'khos.ten as ten_kho',
                'nhan_viens.ho_va_ten as ten_nhan_vien'
            )
            ->first();

        if (!$phieuNhap) {
            return response()->json([
                'status' => 0,
                'message' => 'Không tìm thấy phiếu nhập',
            ], 404);
        }

        $chiTiet = ChiTietPhieuNhap::leftJoin('san_phams', 'chi_tiet_phieu_nhaps.id_san_pham', '=', 'san_phams.id')
            ->where('chi_tiet_phieu_nhaps.id_phieu_nhap', $id)
            ->select(
                'chi_tiet_phieu_nhaps.*',
                'san_phams.ten_san_pham as san_pham_ten',
                'san_phams.don_vi_tinh'
            )
            ->first();

        return response()->json([
            'status' => 1,
            'data' => [
                'phieu_nhap' => $phieuNhap,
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
            ],
            'chi_tiet' => $chiTiet ? [$chiTiet] : [],
        ], 200);
    }

    public function store(PhieuNhapRequest $request)
    {
        return $this->create($request);
    }

    public function create(PhieuNhapRequest $request)
    {
        $tongTienHang = (float) $request->so_luong * (float) $request->don_gia;
        $phanTramChietKhau = (float) ($request->chiet_khau ?? 0);
        $phanTramThueVat = (float) ($request->thue_vat ?? 0);

        $tienChietKhau = $tongTienHang * $phanTramChietKhau / 100;
        $tienSauChietKhau = $tongTienHang - $tienChietKhau;
        $tienThueVat = $tienSauChietKhau * $phanTramThueVat / 100;
        $tongThanhToan = $tienSauChietKhau + $tienThueVat;

        $phieuNhap = PhieuNhap::create([
            'id_kho' => $request->id_kho,
            'id_nha_cung_cap' => $request->id_nha_cung_cap,
            'id_nhan_vien' => $request->id_nhan_vien,
            'ma_phieu' => $request->ma_phieu ?: 'PN' . strtoupper(substr(md5(uniqid(rand(), true)), 0, 6)),
            'ngay_nhap' => $request->ngay_nhap,
            'tong_tien_hang' => $tongTienHang,
            'chiet_khau' => $request->chiet_khau ?? 0,
            'thue_vat' => $request->thue_vat ?? 0,
            'tong_thanh_toan' => $tongThanhToan,
            'da_thanh_toan' => $request->da_thanh_toan ?? 0,
            'con_no' => $tongThanhToan - ($request->da_thanh_toan ?? 0),
            'trang_thai' => $request->trang_thai ?? 1,
            'ghi_chu' => $request->ghi_chu ?? null,
        ]);

        ChiTietPhieuNhap::create([
            'id_phieu_nhap' => $phieuNhap->id,
            'id_san_pham' => $request->id_san_pham,
            'id_lo_hang' => $request->id_lo_hang ?? null,
            'so_luong' => $request->so_luong,
            'don_gia' => $request->don_gia,
            'chiet_khau' => $request->chiet_khau ?? 0,
            'thue_vat' => $request->thue_vat ?? 0,
            'thanh_tien' => $tongTienHang,
            'ghi_chu' => $request->ghi_chu_san_pham ?? null,
        ]);

        TonKho::where('id_san_pham', $request->id_san_pham)->where('id_kho', $request->id_kho)->update([
            'so_luong' => $request->so_luong,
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

        $tongTienHang = (float) $request->so_luong * (float) $request->don_gia;
        $phanTramChietKhau = (float) ($request->chiet_khau ?? 0);
        $phanTramThueVat = (float) ($request->thue_vat ?? 0);

        $tienChietKhau = $tongTienHang * $phanTramChietKhau / 100;
        $tienSauChietKhau = $tongTienHang - $tienChietKhau;
        $tienThueVat = $tienSauChietKhau * $phanTramThueVat / 100;
        $tongThanhToan = $tienSauChietKhau + $tienThueVat;

        $phieuNhap->update([
            'id_kho' => $request->id_kho,
            'id_nha_cung_cap' => $request->id_nha_cung_cap,
            'id_nhan_vien' => $request->id_nhan_vien,
            'ma_phieu' => $request->ma_phieu ?: $phieuNhap->ma_phieu,
            'ngay_nhap' => $request->ngay_nhap,
            'tong_tien_hang' => $tongTienHang,
            'chiet_khau' => $request->chiet_khau ?? 0,
            'thue_vat' => $request->thue_vat ?? 0,
            'tong_thanh_toan' => $tongThanhToan,
            'da_thanh_toan' => $request->da_thanh_toan ?? 0,
            'con_no' => $tongThanhToan - ($request->da_thanh_toan ?? 0),
            'trang_thai' => $request->trang_thai,
            'ghi_chu' => $request->ghi_chu ?? null,
        ]);

        ChiTietPhieuNhap::where('id_phieu_nhap', $id)->delete();

        ChiTietPhieuNhap::create([
            'id_phieu_nhap' => $id,
            'id_san_pham' => $request->id_san_pham,
            'id_lo_hang' => $request->id_lo_hang ?? null,
            'so_luong' => $request->so_luong,
            'don_gia' => $request->don_gia,
            'chiet_khau' => $request->chiet_khau ?? 0,
            'thue_vat' => $request->thue_vat ?? 0,
            'thanh_tien' => $tongTienHang,
            'ghi_chu' => $request->ghi_chu_san_pham ?? null,
        ]);

        // SanPham::where('id', $request->id_san_pham)->update([
        //     'gia_nhap_mac_dinh' => $request->don_gia,

        // ]);

        TonKho::where('id_san_pham', $request->id_san_pham)->where('id_kho', $request->id_kho)->update([
            'so_luong' => $request->so_luong,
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

        ChiTietPhieuNhap::where('id_phieu_nhap', $id)->delete();
        $data->delete();

        return response()->json([
            'status' => 1,
            'message' => 'Xóa phiếu nhập thành công',
        ], 200);
    }
}
