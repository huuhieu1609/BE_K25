<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class ChucVuSeeder extends Seeder
{

    public function run(): void
    {
        Schema::disableForeignKeyConstraints();
        DB::table('chuc_vus')->delete();
        DB::table('chuc_vus')->insert([
            [
                'id' => 1,
                'ten_chuc_vu' => 'Quản lý',
                'slug_chuc_vu' => 'quan-ly',
                'mo_ta' => 'Chức vụ cho quản lý cấp cao',
                'tinh_trang' => 1,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'id' => 2,
                'ten_chuc_vu' => 'Trưởng phòng',
                'slug_chuc_vu' => 'truong-phong',
                'mo_ta' => 'Người đứng đầu, quản lý trực tiếp phòng ban',
                'tinh_trang' => 1,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'id' => 3,
                'ten_chuc_vu' => 'Nhân viên bán hàng',
                'slug_chuc_vu' => 'nhan-vien-ban-hang',
                'mo_ta' => 'Chức vụ dành cho nhân viên kinh doanh',
                'tinh_trang' => 1,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'id' => 4,
                'ten_chuc_vu' => 'Thu ngân',
                'slug_chuc_vu' => 'thu-ngan',
                'mo_ta' => 'Chức vụ chịu trách nhiệm thanh toán và hóa đơn',
                'tinh_trang' => 1,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'id' => 5,
                'ten_chuc_vu' => 'Kho hàng',
                'slug_chuc_vu' => 'kho-hang',
                'mo_ta' => 'Chức vụ xử lý xuất nguyên vật liệu',
                'tinh_trang' => 1,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'id' => 6,
                'ten_chuc_vu' => 'Bảo trì',
                'slug_chuc_vu' => 'bao-tri',
                'mo_ta' => 'Chức vụ bảo trì, sửa chữa thiết bị',
                'tinh_trang' => 1,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
        ]);

        Schema::enableForeignKeyConstraints();
    }
}
