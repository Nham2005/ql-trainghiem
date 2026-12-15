<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Hỗ trợ chức năng Dời lịch tổ chức:
// - lich_trai_nghiem: thêm LyDoDoi (lý do dời) và MaLichMoi (trỏ sang lịch thay thế)
// - don_dat_lich: LyDoHuy đã có sẵn — dùng lại để lưu lý do dời cho đơn
return new class extends Migration
{
    public function up(): void
    {
        // Thêm vào lich_trai_nghiem
        if (Schema::hasTable('lich_trai_nghiem')) {
            Schema::table('lich_trai_nghiem', function (Blueprint $table): void {
                if (! Schema::hasColumn('lich_trai_nghiem', 'LyDoDoi')) {
                    $table->string('LyDoDoi', 500)->nullable()->after('TrangThai');
                }
                if (! Schema::hasColumn('lich_trai_nghiem', 'MaLichMoi')) {
                    $table->unsignedInteger('MaLichMoi')->nullable()->after('LyDoDoi');
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('lich_trai_nghiem')) {
            Schema::table('lich_trai_nghiem', function (Blueprint $table): void {
                $table->dropColumn(['LyDoDoi', 'MaLichMoi']);
            });
        }
    }
};
