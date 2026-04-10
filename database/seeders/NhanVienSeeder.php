<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Hash;

class NhanVienSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Schema::disableForeignKeyConstraints();
        DB::table('nhan_viens')->delete();

        DB::table('nhan_viens')->insert([
            [
                'ho_va_ten' => 'Nguyễn Văn A',
                'so_dien_thoai' => '0901234567',
                'email' => 'vana@example.com',
                'password' => bcrypt('123456'),
                'hash_password' => Hash::make('123456'),
                'dia_chi' => 'Đà Nẵng',
                'ngay_sinh' => '1995-05-10',
                'gioi_tinh' => 1, // 1: Nam, 0: Nữ
                'tinh_trang' => 1,
                'id_chuc_vu' => 1,
                'is_master' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'ho_va_ten' => 'Trần Thị B',
                'so_dien_thoai' => '0912345678',
                'email' => 'thib@example.com',
                'password' => bcrypt('123456'),
                'hash_password' => Hash::make('123456'),
                'dia_chi' => 'Hà Nội',
                'ngay_sinh' => '1998-08-20',
                'gioi_tinh' => 0,
                'tinh_trang' => 1,
                'id_chuc_vu' => 2,
                'is_master' => 0,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'ho_va_ten' => 'Lê Văn C',
                'so_dien_thoai' => '0987654321',
                'email' => 'vanc@example.com',
                'password' => bcrypt('123456'),
                'hash_password' => Hash::make('123456'),
                'dia_chi' => 'TP.HCM',
                'ngay_sinh' => '1993-03-15',
                'gioi_tinh' => 1,
                'tinh_trang' => 1,
                'id_chuc_vu' => 2,
                'is_master' => 0,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        Schema::enableForeignKeyConstraints();
    }
}
