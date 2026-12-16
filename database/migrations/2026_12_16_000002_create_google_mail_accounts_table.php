<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('google_mail_accounts', function (Blueprint $table): void {
            $table->id();
            $table->integer('MaNV')->unique();
            $table->string('GoogleEmail', 255);
            $table->text('RefreshToken');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('google_mail_accounts');
    }
};
