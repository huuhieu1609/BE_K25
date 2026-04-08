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
        Schema::table('khos', function (Blueprint $table) {
            $table->integer('tinh_trang')->default(1)->comment('1: Đang làm việc, 0: Đã nghỉ việc');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('khos', function (Blueprint $table) {
            $table->dropColumn('tinh_trang');
        });
    }
};
