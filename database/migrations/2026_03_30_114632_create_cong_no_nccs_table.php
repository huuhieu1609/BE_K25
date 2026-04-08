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
        Schema::create('cong_no_nccs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_nha_cung_cap')->constrained('nha_cung_caps');
            $table->foreignId('id_phieu_nhap')->constrained('phieu_nhaps');
            $table->double('tong_no')->default(0);
            $table->double('da_tra')->default(0);
            $table->double('con_no')->default(0);
            $table->dateTime('han_thanh_toan')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cong_no_nccs');
    }
};
