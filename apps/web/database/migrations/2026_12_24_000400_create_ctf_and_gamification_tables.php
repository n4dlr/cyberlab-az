<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('challenges', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lesson_id')->nullable()->constrained('lessons')->nullOnDelete();
            $table->string('slug', 120)->unique();
            $table->string('category', 48)->index();
            $table->unsignedTinyInteger('difficulty')->default(1);
            $table->unsignedInteger('points')->default(100);
            $table->string('flag_mode', 32)->default('dynamic_hmac');
            $table->timestamps();
        });

        Schema::create('flags', function (Blueprint $table) {
            $table->id();
            $table->foreignId('challenge_id')->constrained('challenges')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('flag_hmac', 128);
            $table->timestamp('issued_at');
            $table->timestamps();

            $table->unique(['challenge_id', 'user_id']);
        });

        Schema::create('submissions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('challenge_id')->constrained('challenges')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->boolean('is_correct')->default(false)->index();
            $table->string('submitted_hash', 64);
            $table->string('ip', 45)->nullable();
            $table->timestamps();

            $table->index(['challenge_id', 'user_id']);
        });

        Schema::create('hints', function (Blueprint $table) {
            $table->id();
            $table->foreignId('challenge_id')->constrained('challenges')->cascadeOnDelete();
            $table->unsignedTinyInteger('position')->default(1);
            $table->unsignedInteger('cost')->default(10);
            $table->text('body');
            $table->timestamps();

            $table->unique(['challenge_id', 'position']);
        });

        Schema::create('hint_unlocks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('hint_id')->constrained('hints')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['hint_id', 'user_id']);
        });

        Schema::create('writeups', function (Blueprint $table) {
            $table->id();
            $table->foreignId('challenge_id')->constrained('challenges')->cascadeOnDelete();
            $table->foreignId('author_id')->constrained('users')->cascadeOnDelete();
            $table->longText('body');
            $table->string('status', 24)->default('draft')->index();
            $table->timestamps();
        });

        Schema::create('xp_events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('source_type', 48);
            $table->unsignedBigInteger('source_id');
            $table->integer('points');
            $table->timestamps();

            $table->index(['user_id', 'source_type']);
        });

        Schema::create('badges', function (Blueprint $table) {
            $table->id();
            $table->string('slug', 80)->unique();
            $table->string('title', 160);
            $table->json('rule');
            $table->timestamps();
        });

        Schema::create('user_badges', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('badge_id')->constrained('badges')->cascadeOnDelete();
            $table->timestamp('awarded_at');
            $table->timestamps();

            $table->unique(['user_id', 'badge_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_badges');
        Schema::dropIfExists('badges');
        Schema::dropIfExists('xp_events');
        Schema::dropIfExists('writeups');
        Schema::dropIfExists('hint_unlocks');
        Schema::dropIfExists('hints');
        Schema::dropIfExists('submissions');
        Schema::dropIfExists('flags');
        Schema::dropIfExists('challenges');
    }
};
