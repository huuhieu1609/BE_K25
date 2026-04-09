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
        Schema::table('san_phams', function (Blueprint $table) {
            $table->unsignedBigInteger('id_loai_san_pham')->nullable()->after('ten_san_pham');
            $table->text('mo_ta')->nullable()->after('id_loai_san_pham');
            
            $table->foreign('id_loai_san_pham')->references('id')->on('loai_san_phams')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('san_phams', function (Blueprint $table) {
            $table->dropForeign(['id_loai_san_pham']);
            $table->dropColumn(['id_loai_san_pham', 'mo_ta']);
        });
    }
};
