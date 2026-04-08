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
        Schema::create('ton_khos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_kho')->constrained('khos');
            $table->foreignId('id_san_pham')->constrained('san_phams');
            $table->integer('so_luong')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ton_khos');
    }
};
