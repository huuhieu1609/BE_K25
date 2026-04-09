<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class TonKhoSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        Schema::disableForeignKeyConstraints();

        DB::table('ton_khos')->truncate();

        $now = Carbon::now();

        DB::table('ton_khos')->insert([
            [
                'id' => 1,
                'id_kho' => 1,
                'id_san_pham' => 1,
                'so_luong' => 120,
                'trang_thai' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id' => 2,
                'id_kho' => 1,
                'id_san_pham' => 2,
                'so_luong' => 95,
                'trang_thai' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id' => 3,
                'id_kho' => 1,
                'id_san_pham' => 3,
                'so_luong' => 40,
                'trang_thai' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id' => 4,
                'id_kho' => 2,
                'id_san_pham' => 1,
                'so_luong' => 60,
                'trang_thai' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id' => 5,
                'id_kho' => 2,
                'id_san_pham' => 4,
                'so_luong' => 30,
                'trang_thai' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id' => 6,
                'id_kho' => 2,
                'id_san_pham' => 5,
                'so_luong' => 180,
                'trang_thai' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id' => 7,
                'id_kho' => 3,
                'id_san_pham' => 2,
                'so_luong' => 70,
                'trang_thai' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id' => 8,
                'id_kho' => 3,
                'id_san_pham' => 3,
                'so_luong' => 25,
                'trang_thai' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);

        Schema::enableForeignKeyConstraints();
    }
}
