<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SanPhamSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        DB::table('san_phams')->delete();

        DB::table('san_phams')->insert([
            [
                'id'                => 1,
                'ten_san_pham'      => 'Nho Mẫu Đơn',
                'id_loai_san_pham'  => 3, // Thực phẩm
                'mo_ta'             => 'Nho mẫu đơn tươi ngon nhập khẩu từ các nông trại tiêu chuẩn, vị ngọt thanh nội địa.',
                'hinh_anh'          => 'https://tse1.mm.bing.net/th/id/OIP.1SqYM2HBWs9XERxsCusCXQHaE7?pid=Api&P=0&h=220',
                'don_vi_tinh'       => 'Hộp',
                'quan_ly_lo'        => 1,
                'quan_ly_serial'    => 0,
                'thue_vat'          => 10,
                'gia_nhap_mac_dinh' => 100000,
                'gia_ban_mac_dinh'  => 150000,
                'ton_toi_thieu'     => 10,
                'trang_thai'        => 1,
                'created_at'        => Carbon::now(),
                'updated_at'        => Carbon::now(),
            ],
            [
                'id'                => 2,
                'ten_san_pham'      => 'Táo Envy Mỹ',
                'id_loai_san_pham'  => 3,
                'mo_ta'             => 'Táo Envy giòn, ngọt, hương thơm đặc trưng, nhập khẩu chính ngạch.',
                'hinh_anh'          => 'https://tse1.mm.bing.net/th/id/OIP.4qwmZBl_qunpbdZ3DUaiYQHaHa?pid=Api&P=0&h=220',
                'don_vi_tinh'       => 'KG',
                'quan_ly_lo'        => 0,
                'quan_ly_serial'    => 0,
                'thue_vat'          => 10,
                'gia_nhap_mac_dinh' => 80000,
                'gia_ban_mac_dinh'  => 120000,
                'ton_toi_thieu'     => 50,
                'trang_thai'        => 1,
                'created_at'        => Carbon::now(),
                'updated_at'        => Carbon::now(),
            ],
            [
                'id'                => 3,
                'ten_san_pham'      => 'Thịt Bò Mỹ Prime',
                'id_loai_san_pham'  => 3,
                'mo_ta'             => 'Thịt bò Mỹ loại hảo hạng, vân mỡ đều, thích hợp làm steak.',
                'hinh_anh'          => 'https://tse4.mm.bing.net/th/id/OIP.fdWBtbFKIm59Y54Az8fQVwHaHa?pid=Api&P=0&h=220',
                'don_vi_tinh'       => 'KG',
                'quan_ly_lo'        => 1,
                'quan_ly_serial'    => 0,
                'thue_vat'          => 8,
                'gia_nhap_mac_dinh' => 350000,
                'gia_ban_mac_dinh'  => 450000,
                'ton_toi_thieu'     => 20,
                'trang_thai'        => 1,
                'created_at'        => Carbon::now(),
                'updated_at'        => Carbon::now(),
            ],
            [
                'id'                => 4,
                'ten_san_pham'      => 'Cá Hồi Nauy Tươi',
                'id_loai_san_pham'  => 3,
                'mo_ta'             => 'Cá hồi Nauy nhập khẩu hàng ngày, chất lượng sashimi.',
                'hinh_anh'          => 'https://tse1.mm.bing.net/th/id/OIP.uDNdqOQnZ2bywkYvejAf_wHaE8?pid=Api&P=0&h=220',
                'don_vi_tinh'       => 'KG',
                'quan_ly_lo'        => 1,
                'quan_ly_serial'    => 0,
                'thue_vat'          => 10,
                'gia_nhap_mac_dinh' => 280000,
                'gia_ban_mac_dinh'  => 380000,
                'ton_toi_thieu'     => 15,
                'trang_thai'        => 1,
                'created_at'        => Carbon::now(),
                'updated_at'        => Carbon::now(),
            ],
            [
                'id'                => 5,
                'ten_san_pham'      => 'Sữa Tươi Tiệt Trùng',
                'id_loai_san_pham'  => 3,
                'mo_ta'             => 'Sữa tươi sạch nguyên chất, giàu canxi và vitamin.',
                'hinh_anh'          => 'https://tse2.mm.bing.net/th/id/OIP.10KGM3dGG7hbaEYgp4ebyQHaHa?pid=Api&P=0&h=220',
                'don_vi_tinh'       => 'Lốc',
                'quan_ly_lo'        => 0,
                'quan_ly_serial'    => 0,
                'thue_vat'          => 10,
                'gia_nhap_mac_dinh' => 25000,
                'gia_ban_mac_dinh'  => 32000,
                'ton_toi_thieu'     => 100,
                'trang_thai'        => 1,
                'created_at'        => Carbon::now(),
                'updated_at'        => Carbon::now(),
            ],
        ]);
    }
}
