<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class KhuyenMaiSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        DB::table('khuyen_mais')->delete();

        DB::table('khuyen_mais')->insert([
            [
                'id' => 1,
                'ma_code' => 'KM2026A',
                'ten' => 'Giảm 10% Tết',
                'kieu' => 1,
                'gia_tri' => 10,
                'tu_ngay' => Carbon::now()->subDays(2),
                'den_ngay' => Carbon::now()->addDays(10),
                'dieu_kien_toi_thieu' => 500000,
                'trang_thai' => 1,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'id' => 2,
                'ma_code' => 'KM2026B',
                'ten' => 'Giảm 50k cho đơn 500k',
                'kieu' => 0,
                'gia_tri' => 50000,
                'tu_ngay' => Carbon::now(),
                'den_ngay' => Carbon::now()->addDays(30),
                'dieu_kien_toi_thieu' => 500000,
                'trang_thai' => 1,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'id' => 3,
                'ma_code' => 'KM2026C',
                'ten' => 'Miễn phí giao hàng',
                'kieu' => 0,
                'gia_tri' => 0,
                'tu_ngay' => Carbon::now()->addDays(1),
                'den_ngay' => Carbon::now()->addDays(15),
                'dieu_kien_toi_thieu' => 300000,
                'trang_thai' => 1,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'id' => 4,
                'ma_code' => 'KM2026D',
                'ten' => 'Giảm 20% toàn bộ',
                'kieu' => 1,
                'gia_tri' => 20,
                'tu_ngay' => Carbon::now()->subDays(5),
                'den_ngay' => Carbon::now()->addDays(5),
                'dieu_kien_toi_thieu' => 1000000,
                'trang_thai' => 1,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'id' => 5,
                'ma_code' => 'KM2026E',
                'ten' => 'Ưu đãi khách hàng mới',
                'kieu' => 0,
                'gia_tri' => 100000,
                'tu_ngay' => Carbon::now(),
                'den_ngay' => Carbon::now()->addDays(45),
                'dieu_kien_toi_thieu' => 0,
                'trang_thai' => 1,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
        ]);
    }
}
