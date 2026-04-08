<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('phieu_nhaps', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_kho')->constrained('khos');
            $table->foreignId('id_nha_cung_cap')->constrained('nha_cung_caps');
            $table->foreignId('id_nhan_vien')->constrained('nhan_viens');
            $table->string('ma_phieu')->unique();
            $table->dateTime('ngay_nhap');
            $table->double('tong_tien_hang')->default(0);
            $table->double('chiet_khau')->default(0);
            $table->double('thue_vat')->default(0);
            $table->double('tong_thanh_toan')->default(0);
            $table->double('da_thanh_toan')->default(0);
            $table->double('con_no')->default(0);
            $table->integer('trang_thai')->default(1);
            $table->text('ghi_chu')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('phieu_nhaps');
    }
};
