<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class LoaiSanPhamSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        Schema::disableForeignKeyConstraints();
        DB::table('loai_san_phams')->delete();

        DB::table('loai_san_phams')->insert([
            [
                'id' => 1,
                'ten' => 'Điện tử',
                'mo_ta' => 'Sản phẩm điện tử, thiết bị công nghệ',
                'trang_thai' => 1,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'id' => 2,
                'ten' => 'Thời trang',
                'mo_ta' => 'Quần áo, giày dép và phụ kiện thời trang',
                'trang_thai' => 1,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'id' => 3,
                'ten' => 'Thực phẩm',
                'mo_ta' => 'Thực phẩm tươi sống và đồ khô',
                'trang_thai' => 1,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'id' => 4,
                'ten' => 'Nội thất',
                'mo_ta' => 'Đồ nội thất và trang trí nhà cửa',
                'trang_thai' => 1,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'id' => 5,
                'ten' => 'Văn phòng phẩm',
                'mo_ta' => 'Vật dụng văn phòng và học tập',
                'trang_thai' => 1,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
        ]);

        Schema::enableForeignKeyConstraints();
    }
}
