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
        Schema::create('san_phams', function (Blueprint $table) {
            $table->id();
            $table->string('ten_san_pham');
            $table->string('hinh_anh')->nullable();
            $table->string('don_vi_tinh')->nullable();
            $table->integer('quan_ly_lo')->default(0)->comment('0: Khong, 1: Co');
            $table->integer('quan_ly_serial')->default(0)->comment('0: Khong, 1: Co');
            $table->double('thue_vat')->default(0);
            $table->double('gia_nhap_mac_dinh')->default(0);
            $table->double('gia_ban_mac_dinh')->default(0);
            $table->integer('ton_toi_thieu')->default(0);
            $table->integer('trang_thai')->default(1);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('san_phams');
    }
};
