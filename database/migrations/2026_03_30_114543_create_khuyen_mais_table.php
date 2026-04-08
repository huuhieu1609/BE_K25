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
        Schema::create('khuyen_mais', function (Blueprint $table) {
            $table->id();
            $table->string('ma_code')->unique();
            $table->string('ten');
            $table->integer('kieu')->comment('0: VND, 1: %');
            $table->double('gia_tri');
            $table->dateTime('tu_ngay');
            $table->dateTime('den_ngay');
            $table->double('dieu_kien_toi_thieu')->default(0);
            $table->integer('trang_thai')->default(1);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('khuyen_mais');
    }
};
