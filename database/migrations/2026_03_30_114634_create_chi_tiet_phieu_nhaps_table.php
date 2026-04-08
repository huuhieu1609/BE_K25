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
        Schema::create('chi_tiet_phieu_nhaps', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_phieu_nhap')->constrained('phieu_nhaps');
            $table->foreignId('id_san_pham')->constrained('san_phams');
            $table->string('id_lo_hang')->nullable();
            $table->integer('so_luong');
            $table->double('don_gia');
            $table->double('chiet_khau')->default(0);
            $table->double('thue_vat')->default(0);
            $table->double('thanh_tien');
            $table->text('ghi_chu')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('chi_tiet_phieu_nhaps');
    }
};
