<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use phpDocumentor\Reflection\Types\Nullable;

return new class extends Migration
{
    
    public function up(): void
    {
        Schema::create('nhan_viens', function (Blueprint $table) {
            $table->id();
            $table->string('ho_va_ten');
            $table->string('so_dien_thoai');
            $table->string('email')->unique();
            $table->string('password');
            $table->string('hash_password')->nullable();
            $table->string('dia_chi');
            $table->string('ngay_sinh');
            $table->string('gioi_tinh')->comment('1: Nam, 0: Nu, 2: Khac');
            $table->string('tinh_trang')->default(1)->comment('1: active, 0: inactive');
            $table->string('id_chuc_vu')->default(0)->comment('0: Nhan vien, 1: Quan ly');
            $table->string('is_master')->default(0)->comment('0: không phải master, 1: là master');
            $table->timestamps();
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('nhan_viens');
    }
};
