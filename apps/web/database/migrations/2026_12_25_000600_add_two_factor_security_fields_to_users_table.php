<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->unsignedBigInteger('totp_last_used_slice')->nullable()->after('totp_secret');
            $table->json('totp_recovery_codes')->nullable()->after('totp_last_used_slice');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['totp_last_used_slice', 'totp_recovery_codes']);
        });
    }
};
