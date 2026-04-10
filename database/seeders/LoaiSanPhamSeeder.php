<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LoaiSanPhamSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        DB::table('loai_san_phams')->delete();

        DB::table('loai_san_phams')->insert([
            [
                'id' => 1,
                'ten' => 'Thực phẩm tươi sống',
                'mo_ta' => 'Các loại thịt, cá, hải sản, rau củ và trái cây tươi',
                'trang_thai' => 1,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'id' => 2,
                'ten' => 'Thực phẩm đóng gói & Đồ khô',
                'mo_ta' => 'Gạo, mì tôm, đồ hộp, gia vị, dầu ăn các loại',
                'trang_thai' => 1,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'id' => 3,
                'ten' => 'Đồ uống & Giải khát',
                'mo_ta' => 'Nước ngọt, bia, rượu, nước khoáng, nước ép',
                'trang_thai' => 1,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'id' => 4,
                'ten' => 'Hóa mỹ phẩm & Chăm sóc cá nhân',
                'mo_ta' => 'Dầu gội, sữa tắm, kem đánh răng, mỹ phẩm, đồ dùng cá nhân',
                'trang_thai' => 1,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'id' => 5,
                'ten' => 'Sữa & Sản phẩm cho bé',
                'mo_ta' => 'Các loại sữa bột, sữa tươi, bỉm tả và đồ dùng mẹ & bé',
                'trang_thai' => 1,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'id' => 6,
                'ten' => 'Chăm sóc nhà cửa',
                'mo_ta' => 'Bột giặt, nước rửa chén, chất tẩy rửa, dụng cụ vệ sinh',
                'trang_thai' => 1,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'id' => 7,
                'ten' => 'Bánh kẹo & Đồ ăn vặt',
                'mo_ta' => 'Các loại bánh kẹo, snack, socola, mứt',
                'trang_thai' => 1,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'id' => 8,
                'ten' => 'Đồ gia dụng',
                'mo_ta' => 'Bát đĩa, xoong nồi, ly tách, đồ nhựa gia dụng nhỏ',
                'trang_thai' => 1,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
        ]);
    }
}
