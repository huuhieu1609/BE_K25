<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class KhoSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        DB::table('khos')->delete();

        DB::table('khos')->insert([
            [
                'id' => 1,
                'ten' => 'Kho Trung Tâm',
                'ghi_chu' => 'Kho chính tại trụ sở',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'id' => 2,
                'ten' => 'Kho HCM',
                'ghi_chu' => 'Kho chi nhánh ở TP.HCM',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'id' => 3,
                'ten' => 'Kho Hà Nội',
                'ghi_chu' => 'Kho chi nhánh ở Hà Nội',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'id' => 4,
                'ten' => 'Kho Lưu Trữ',
                'ghi_chu' => 'Kho lưu trữ hàng tồn kho lâu dài',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'id' => 5,
                'ten' => 'Kho Online',
                'ghi_chu' => 'Kho dành cho đơn hàng online',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
        ]);
    }
}
