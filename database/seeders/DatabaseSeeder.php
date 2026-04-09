<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $this->call([
            ChucNangSeeder::class,
            ChucVuSeeder::class,
            LoaiSanPhamSeeder::class,
            SanPhamSeeder::class,
            KhuyenMaiSeeder::class,
            KhoSeeder::class,
            KhachHangSeeder::class,
            NhaCungCapSeeder::class,
        ]);
    }
}
