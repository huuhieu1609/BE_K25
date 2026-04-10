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
            KhoSeeder::class,
            SanPhamSeeder::class,
            TonKhoSeeder::class,
            KhuyenMaiSeeder::class,
            KhuyenMaiSanPhamSeeder::class,
            KhachHangSeeder::class,
            NhaCungCapSeeder::class,
            NhanVienSeeder::class,
            CaLamViecSeeder::class,
            PhieuNhapSeeder::class,
        ]);
    }
}
