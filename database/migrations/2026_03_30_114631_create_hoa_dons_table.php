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
        Schema::create('hoa_dons', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_ca_lam_viec')->constrained('ca_lam_viecs');
            $table->foreignId('id_nhan_vien')->constrained('nhan_viens');
            $table->foreignId('id_khach_hang')->nullable()->constrained('khach_hangs');
            $table->string('ma_hoa_don')->unique();
            $table->dateTime('ngay_ban');
            $table->double('tong_tien_hang')->default(0);
            $table->double('giam_gia')->default(0);
            $table->double('thue_vat')->default(0);
            $table->double('tong_thanh_toan')->default(0);
            $table->integer('loai_thanh_toan')->comment('0: Tien mat, 1: Chuyen khoan');
            $table->integer('is_thanh_toan')->default(0);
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
        Schema::dropIfExists('hoa_dons');
    }
};
