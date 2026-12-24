<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('labs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lesson_id')->constrained('lessons')->cascadeOnDelete();
            $table->string('slug', 120)->unique();
            $table->string('runtime', 24)->default('docker');
            $table->string('image', 160);
            $table->decimal('cpu_limit', 4, 2)->default(0.50);
            $table->unsignedInteger('mem_limit')->default(256);
            $table->unsignedSmallInteger('ttl_minutes')->default(60);
            $table->string('network_profile', 60)->default('isolated_internal');
            $table->timestamps();

            $table->index('lesson_id');
        });

        Schema::create('lab_instances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lab_id')->constrained('labs')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('status', 24)->default('starting')->index();
            $table->string('container_ref', 128)->nullable();
            $table->string('network_ref', 128)->nullable();
            $table->timestamp('started_at')->nullable();
            $table->timestamp('expires_at')->nullable()->index();
            $table->timestamps();

            $table->index(['user_id', 'status']);
        });

        Schema::create('lab_events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lab_instance_id')->constrained('lab_instances')->cascadeOnDelete();
            $table->string('type', 48)->index();
            $table->json('payload')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lab_events');
        Schema::dropIfExists('lab_instances');
        Schema::dropIfExists('labs');
    }
};
