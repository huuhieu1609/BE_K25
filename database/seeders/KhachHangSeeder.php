<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Hash;

class KhachHangSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        Schema::disableForeignKeyConstraints();
        DB::table('khach_hangs')->delete();

        DB::table('khach_hangs')->insert([
            [
                'id' => 1,
                'ho_ten' => 'Nguyễn Văn A',
                'so_dien_thoai' => '0912345678',
                'email' => 'nguyenvana@example.com',
                'dia_chi' => '123 Lê Lợi, Quận 1, TP.HCM',
                'diem_tich_luy' => 120,
                'ghi_chu' => 'Khách hàng thường xuyên',
                'password' => bcrypt('123456'),
                'hash_password' => Hash::make('123456'),
                'trang_thai' => 1,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'id' => 2,
                'ho_ten' => 'Trần Thị B',
                'so_dien_thoai' => '0987654321',
                'email' => 'tranthib@example.com',
                'dia_chi' => '456 Nguyễn Trãi, Quận 5, TP.HCM',
                'diem_tich_luy' => 80,
                'ghi_chu' => 'Khách hàng mới',
                'password' => bcrypt('123456'),
                'hash_password' => Hash::make('123456'),
                'trang_thai' => 1,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'id' => 3,
                'ho_ten' => 'Lê Văn C',
                'so_dien_thoai' => '0909123456',
                'email' => 'levanc@example.com',
                'dia_chi' => '789 Phạm Ngũ Lão, Quận 1, TP.HCM',
                'diem_tich_luy' => 200,
                'ghi_chu' => 'Khách hàng VIP',
                'password' => bcrypt('123456'),
                'hash_password' => Hash::make('123456'),
                'trang_thai' => 1,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'id' => 4,
                'ho_ten' => 'Phạm Thị D',
                'so_dien_thoai' => '0933123456',
                'email' => 'phamthid@example.com',
                'dia_chi' => '12 Trần Hưng Đạo, Quận 5, TP.HCM',
                'diem_tich_luy' => 45,
                'ghi_chu' => 'Khách hàng trả góp',
                'password' => bcrypt('123456'),
                'hash_password' => Hash::make('123456'),
                'trang_thai' => 1,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'id' => 5,
                'ho_ten' => 'Đặng Minh E',
                'so_dien_thoai' => '0944123456',
                'email' => 'dangminhe@example.com',
                'dia_chi' => '34 Hàm Nghi, Quận 1, TP.HCM',
                'diem_tich_luy' => 65,
                'ghi_chu' => 'Khách hàng đặt online',
                'password' => bcrypt('123456'),
                'hash_password' => Hash::make('123456'),
                'trang_thai' => 1,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
        ]);

        Schema::enableForeignKeyConstraints();
    }
}
