<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class ChucNangSeeder extends Seeder
{
    public function run(): void
    {
        Schema::disableForeignKeyConstraints();
        DB::table('chuc_nangs')->delete();
        DB::table('chuc_nangs')->insert([
            [
                'id'                => 1,
                'ten_chuc_nang'     => 'Quản lý chức vụ',
                'url_chuc_nang'     => 'api/admin/chuc-vu/',
                'method_chuc_nang'  => 'GET',
                'mo_ta_chuc_nang'   => 'Quản lý chức vụ',
                'created_at'        => Carbon::now(),
                'updated_at'        => Carbon::now(),
            ],
            [
                'id'                => 2,
                'ten_chuc_nang'     => 'Thêm chức vụ',
                'url_chuc_nang'     => 'api/admin/chuc-vu/create',
                'method_chuc_nang'  => 'POST',
                'mo_ta_chuc_nang'   => 'Thêm chức vụ',
                'created_at'        => Carbon::now(),
                'updated_at'        => Carbon::now(),
            ],
            [
                'id' => 3,
                'ten_chuc_nang' => 'Sửa chức vụ',
                'url_chuc_nang' => 'api/admin/chuc-vu/update',
                'method_chuc_nang' => 'PUT',
                'mo_ta_chuc_nang' => 'Sửa chức vụ',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'id' => 4,
                'ten_chuc_nang' => 'Xóa chức vụ',
                'url_chuc_nang' => 'api/admin/chuc-vu/delete/{id}',
                'method_chuc_nang' => 'DELETE',
                'mo_ta_chuc_nang' => 'Xóa chức vụ',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'id' => 5,
                'ten_chuc_nang' => 'Danh sách nhân viên',
                'url_chuc_nang' => 'api/admin/nhan-vien/',
                'method_chuc_nang' => 'GET',
                'mo_ta_chuc_nang' => 'Danh sách nhân viên',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'id' => 6,
                'ten_chuc_nang' => 'Thêm nhân viên',
                'url_chuc_nang' => 'api/admin/nhan-vien/create',
                'method_chuc_nang' => 'POST',
                'mo_ta_chuc_nang' => 'Thêm nhân viên',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'id' => 7,
                'ten_chuc_nang' => 'Sửa nhân viên',
                'url_chuc_nang' => 'api/admin/nhan-vien/update',
                'method_chuc_nang' => 'PUT',
                'mo_ta_chuc_nang' => 'Sửa nhân viên',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'id' => 8,
                'ten_chuc_nang' => 'Xóa nhân viên',
                'url_chuc_nang' => 'api/admin/nhan-vien/delete/{id}',
                'method_chuc_nang' => 'DELETE',
                'mo_ta_chuc_nang' => 'Xóa nhân viên',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
        ]);

        Schema::enableForeignKeyConstraints();
    }
}
