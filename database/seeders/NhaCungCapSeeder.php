<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class NhaCungCapSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        Schema::disableForeignKeyConstraints();
        DB::table('nha_cung_caps')->delete();

        DB::table('nha_cung_caps')->insert([
            [
                'id' => 1,
                'ten' => 'Công ty TNHH ABC',
                'so_dien_thoai' => '02812345678',
                'email' => 'abc@supplier.com',
                'dia_chi' => '10 Nguyễn Huệ, Quận 1, TP.HCM',
                'ma_so_thue' => '0101234567',
                'ghi_chu' => 'Nhà cung cấp thiết bị điện tử',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'id' => 2,
                'ten' => 'Công ty TNHH XYZ',
                'so_dien_thoai' => '02887654321',
                'email' => 'xyz@supplier.com',
                'dia_chi' => '15 Trần Hưng Đạo, Quận 5, TP.HCM',
                'ma_so_thue' => '0207654321',
                'ghi_chu' => 'Nhà cung cấp quần áo',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'id' => 3,
                'ten' => 'Công ty TNHH Minh An',
                'so_dien_thoai' => '02899887766',
                'email' => 'minhan@supplier.com',
                'dia_chi' => '22 Lê Văn Sỹ, Quận 3, TP.HCM',
                'ma_so_thue' => '0309988776',
                'ghi_chu' => 'Nhà cung cấp thực phẩm',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'id' => 4,
                'ten' => 'Công ty CP Hưng Thịnh',
                'so_dien_thoai' => '02866778899',
                'email' => 'hungthinh@supplier.com',
                'dia_chi' => '30 Phan Đình Phùng, Quận Phú Nhuận, TP.HCM',
                'ma_so_thue' => '0406677889',
                'ghi_chu' => 'Nhà cung cấp đồ nội thất',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'id' => 5,
                'ten' => 'Công ty TNHH An Phát',
                'so_dien_thoai' => '02844556677',
                'email' => 'anphat@supplier.com',
                'dia_chi' => '55 Hoàng Văn Thụ, Quận Tân Bình, TP.HCM',
                'ma_so_thue' => '0504455667',
                'ghi_chu' => 'Nhà cung cấp văn phòng phẩm',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
        ]);

        Schema::enableForeignKeyConstraints();
    }
}
