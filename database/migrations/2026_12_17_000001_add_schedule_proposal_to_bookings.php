<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('don_dat_lich', 'MaLichDeXuat')) {
            Schema::table('don_dat_lich', fn (Blueprint $table) => $table->unsignedInteger('MaLichDeXuat')->nullable()->index());
        }
        if (!Schema::hasColumn('don_dat_lich', 'TrangThaiXacNhanDoi')) {
            Schema::table('don_dat_lich', fn (Blueprint $table) => $table->string('TrangThaiXacNhanDoi', 30)->nullable());
        }
    }

    public function down(): void
    {
        Schema::table('don_dat_lich', fn (Blueprint $table) => $table->dropColumn(['MaLichDeXuat', 'TrangThaiXacNhanDoi']));
    }
};
