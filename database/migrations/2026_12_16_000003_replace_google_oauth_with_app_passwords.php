<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('google_mail_accounts', function (Blueprint $table): void {
            $table->dropColumn(['GoogleEmail', 'RefreshToken']);
        });

        Schema::table('google_mail_accounts', function (Blueprint $table): void {
            $table->string('SenderEmail', 255)->nullable();
            $table->text('AppPassword')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('google_mail_accounts', function (Blueprint $table): void {
            $table->dropColumn(['SenderEmail', 'AppPassword']);
        });

        Schema::table('google_mail_accounts', function (Blueprint $table): void {
            $table->string('GoogleEmail', 255)->nullable();
            $table->text('RefreshToken')->nullable();
        });
    }
};
