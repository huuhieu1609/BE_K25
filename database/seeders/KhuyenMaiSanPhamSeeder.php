<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class KhuyenMaiSanPhamSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        Schema::disableForeignKeyConstraints();

        DB::table('khuyen_mai_san_phams')->truncate();

        $now = Carbon::now();

        DB::table('khuyen_mai_san_phams')->insert([
            [
                'id' => 1,
                'id_khuyen_mai' => 1,
                'id_san_pham' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id' => 2,
                'id_khuyen_mai' => 1,
                'id_san_pham' => 2,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id' => 3,
                'id_khuyen_mai' => 2,
                'id_san_pham' => 3,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id' => 4,
                'id_khuyen_mai' => 2,
                'id_san_pham' => 4,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id' => 5,
                'id_khuyen_mai' => 3,
                'id_san_pham' => 5,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id' => 6,
                'id_khuyen_mai' => 4,
                'id_san_pham' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id' => 7,
                'id_khuyen_mai' => 5,
                'id_san_pham' => 2,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);

        Schema::enableForeignKeyConstraints();
    }
}
