<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class PhieuNhapSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $now = Carbon::now();

        // Lấy ID đầu tiên của các bảng liên quan để tránh cứng ID
        $khoId = DB::table('khos')->first()->id ?? 1;
        $khoId2 = DB::table('khos')->skip(1)->first()->id ?? $khoId;

        $nccId = DB::table('nha_cung_caps')->first()->id ?? 1;
        $nccId2 = DB::table('nha_cung_caps')->skip(1)->first()->id ?? $nccId;

        $nvId = DB::table('nhan_viens')->first()->id ?? 1;
        $nvId2 = DB::table('nhan_viens')->skip(1)->first()->id ?? $nvId;

        // Lấy danh sách ID sản phẩm (cần ít nhất 4 SP)
        $spIds = DB::table('san_phams')->pluck('id')->toArray();
        $sp1 = $spIds[0] ?? 1;
        $sp2 = $spIds[1] ?? 2;
        $sp3 = $spIds[2] ?? 3;
        $sp4 = $spIds[3] ?? 4;

        // Xóa dữ liệu cũ nếu muốn (tùy chọn)
        \Illuminate\Support\Facades\Schema::disableForeignKeyConstraints();
        DB::table('chi_tiet_phieu_nhaps')->truncate();
        DB::table('phieu_nhaps')->truncate();
        \Illuminate\Support\Facades\Schema::enableForeignKeyConstraints();

        // Tạo 3 phiếu nhập mẫu
        $phieuNhaps = [
            [
                'id_kho' => $khoId,
                'id_nha_cung_cap' => $nccId,
                'id_nhan_vien' => $nvId,
                'ma_phieu' => 'PN0001',
                'ngay_nhap' => $now->copy()->subDays(10)->format('Y-m-d'),
                'tong_tien_hang' => 1500000,
                'chiet_khau' => 0,
                'thue_vat' => 0,
                'tong_thanh_toan' => 1500000,
                'da_thanh_toan' => 1500000,
                'con_no' => 0,
                'trang_thai' => 1,
                'ghi_chu' => 'Nhập hàng đợt 1',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id_kho' => $khoId,
                'id_nha_cung_cap' => $nccId2,
                'id_nhan_vien' => $nvId,
                'ma_phieu' => 'PN0002',
                'ngay_nhap' => $now->copy()->subDays(5)->format('Y-m-d'),
                'tong_tien_hang' => 3200000,
                'chiet_khau' => 200000,
                'thue_vat' => 300000,
                'tong_thanh_toan' => 3300000,
                'da_thanh_toan' => 1000000,
                'con_no' => 2300000,
                'trang_thai' => 0,
                'ghi_chu' => 'Nhập hàng đợt 2 - Còn nợ',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id_kho' => $khoId2,
                'id_nha_cung_cap' => $nccId,
                'id_nhan_vien' => $nvId2,
                'ma_phieu' => 'PN0003',
                'ngay_nhap' => $now->format('Y-m-d'),
                'tong_tien_hang' => 5000000,
                'chiet_khau' => 0,
                'thue_vat' => 500000,
                'tong_thanh_toan' => 5500000,
                'da_thanh_toan' => 5500000,
                'con_no' => 0,
                'trang_thai' => 1,
                'ghi_chu' => 'Nhập hàng đợt 3',
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ];

        DB::table('phieu_nhaps')->insert($phieuNhaps);

        // Lấy ID phiếu nhập vừa tạo
        $pn1 = DB::table('phieu_nhaps')->where('ma_phieu', 'PN0001')->first()->id;
        $pn2 = DB::table('phieu_nhaps')->where('ma_phieu', 'PN0002')->first()->id;
        $pn3 = DB::table('phieu_nhaps')->where('ma_phieu', 'PN0003')->first()->id;

        // Tạo chi tiết cho các phiếu nhập mẫu
        $chiTietPhieuNhaps = [
            // Chi tiết PN0001
            [
                'id_phieu_nhap' => $pn1,
                'id_san_pham' => $sp1,
                'id_lo_hang' => null,
                'so_luong' => 50,
                'don_gia' => 10000,
                'chiet_khau' => 0,
                'thue_vat' => 0,
                'thanh_tien' => 500000,
                'ghi_chu' => null,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id_phieu_nhap' => $pn1,
                'id_san_pham' => $sp2,
                'id_lo_hang' => null,
                'so_luong' => 20,
                'don_gia' => 50000,
                'chiet_khau' => 0,
                'thue_vat' => 0,
                'thanh_tien' => 1000000,
                'ghi_chu' => null,
                'created_at' => $now,
                'updated_at' => $now,
            ],

            // Chi tiết PN0002
            [
                'id_phieu_nhap' => $pn2,
                'id_san_pham' => $sp3,
                'id_lo_hang' => null,
                'so_luong' => 100,
                'don_gia' => 32000,
                'chiet_khau' => 0,
                'thue_vat' => 0,
                'thanh_tien' => 3200000,
                'ghi_chu' => null,
                'created_at' => $now,
                'updated_at' => $now,
            ],

            // Chi tiết PN0003
            [
                'id_phieu_nhap' => $pn3,
                'id_san_pham' => $sp4,
                'id_lo_hang' => null,
                'so_luong' => 200,
                'don_gia' => 25000,
                'chiet_khau' => 0,
                'thue_vat' => 0,
                'thanh_tien' => 5000000,
                'ghi_chu' => null,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ];

        DB::table('chi_tiet_phieu_nhaps')->insert($chiTietPhieuNhaps);
    }
}
