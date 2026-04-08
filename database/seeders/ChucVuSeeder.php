<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ChucVuSeeder extends Seeder
{

    public function run(): void
    {
        DB::table('chuc_vus')->delete();

        DB::table('chuc_vus')->insert([
            [
                'id' => 1,
                'ten_chuc_vu' => 'Quản lý',
                'slug_chuc_vu' => 'Chức vụ cho quản lý cấp cao',
                'tinh_trang' => 1,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'id' => 2,
                'ten_chuc_vu' => 'Nhân viên bán hàng',
                'slug_chuc_vu' => 'Chức vụ dành cho nhân viên kinh doanh',
                'tinh_trang' => 1,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'id' => 3,
                'ten_chuc_vu' => 'Thu ngân',
                'slug_chuc_vu' => 'Chức vụ chịu trách nhiệm thanh toán và hóa đơn',
                'tinh_trang' => 1,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'id' => 4,
                'ten_chuc_vu' => 'Kho hàng',
                'slug_chuc_vu' => 'Chức vụ xử lý nhập xuất kho',
                'tinh_trang' => 1,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'id' => 5,
                'ten_chuc_vu' => 'Bảo trì',
                'slug_chuc_vu' => 'Chức vụ bảo trì, sửa chữa thiết bị',
                'tinh_trang' => 1,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
        ]);
    }
}
