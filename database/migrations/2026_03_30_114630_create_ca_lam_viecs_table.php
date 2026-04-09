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
        Schema::create('ca_lam_viecs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('nhan_vien_id')->constrained('nhan_viens');
            $table->dateTime('gio_mo');
            $table->dateTime('gio_dong')->nullable();
            $table->double('tien_dau_ca')->default(0);
            $table->double('tien_ket_ca')->default(0)->nullable();
            $table->double('chenh_lech')->default(0)->nullable();
            $table->text('ghi_chu')->nullable();
            $table->integer('trang_thai')->default(1);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ca_lam_viecs');
    }
};
