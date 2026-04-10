<?php

namespace Database\Seeders;

use App\Models\Kho;
use App\Models\NhaCungCap;
use App\Models\NhanVien;
use App\Models\PhieuNhap;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PhieuNhapSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \Illuminate\Support\Facades\Schema::disableForeignKeyConstraints();
        PhieuNhap::truncate();

        // Lấy danh sách ID dựa trên tên
        $khoTrungTam = Kho::where('ten', 'Kho Trung Tâm')->first();
        $khoHCM      = Kho::where('ten', 'Kho HCM')->first();
        
        $nccABC      = NhaCungCap::where('ten', 'Công ty TNHH ABC')->first();
        $nccXYZ      = NhaCungCap::where('ten', 'Công ty TNHH XYZ')->first();
        $nccAnPhat   = NhaCungCap::where('ten', 'Công ty TNHH An Phát')->first();

        $nvA         = NhanVien::where('ho_va_ten', 'Nguyễn Văn A')->first();
        $nvB         = NhanVien::where('ho_va_ten', 'Trần Thị B')->first();

        // Mảng dữ liệu mẫu
        $data = [
            [
                'id_kho'            => $khoTrungTam ? $khoTrungTam->id : 1,
                'id_nha_cung_cap'   => $nccABC ? $nccABC->id : 1,
                'id_nhan_vien'      => $nvA ? $nvA->id : 1,
                'ma_phieu'          => 'PN' . Carbon::now()->format('ymd') . '001',
                'ngay_nhap'         => Carbon::now()->subDays(5),
                'tong_tien_hang'    => 10000000,
                'chiet_khau'        => 500000,
                'thue_vat'          => 950000,
                'tong_thanh_toan'   => 10450000,
                'da_thanh_toan'     => 10450000,
                'con_no'            => 0,
                'trang_thai'        => 1,
                'ghi_chu'           => 'Nhập hàng linh kiện đợt 1',
            ],
            [
                'id_kho'            => $khoHCM ? $khoHCM->id : 2,
                'id_nha_cung_cap'   => $nccXYZ ? $nccXYZ->id : 2,
                'id_nhan_vien'      => $nvB ? $nvB->id : 2,
                'ma_phieu'          => 'PN' . Carbon::now()->format('ymd') . '002',
                'ngay_nhap'         => Carbon::now()->subDays(3),
                'tong_tien_hang'    => 20000000,
                'chiet_khau'        => 0,
                'thue_vat'          => 2000000,
                'tong_thanh_toan'   => 22000000,
                'da_thanh_toan'     => 15000000,
                'con_no'            => 7000000,
                'trang_thai'        => 1,
                'ghi_chu'           => 'Nhập quần áo mẫu mới',
            ],
            [
                'id_kho'            => $khoTrungTam ? $khoTrungTam->id : 1,
                'id_nha_cung_cap'   => $nccAnPhat ? $nccAnPhat->id : 5,
                'id_nhan_vien'      => $nvA ? $nvA->id : 1,
                'ma_phieu'          => 'PN' . Carbon::now()->format('ymd') . '003',
                'ngay_nhap'         => Carbon::now()->subDays(1),
                'tong_tien_hang'    => 5000000,
                'chiet_khau'        => 200000,
                'thue_vat'          => 480000,
                'tong_thanh_toan'   => 5280000,
                'da_thanh_toan'     => 0,
                'con_no'            => 5280000,
                'trang_thai'        => 1,
                'ghi_chu'           => 'Nhập văn phòng phẩm quý 2',
            ],
        ];

        foreach ($data as $item) {
            PhieuNhap::create($item);
        }
        \Illuminate\Support\Facades\Schema::enableForeignKeyConstraints();
    }
}
