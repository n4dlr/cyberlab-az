<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tracks', function (Blueprint $table) {
            $table->id();
            $table->string('slug', 80)->unique();
            $table->string('title', 160);
            $table->text('description')->nullable();
            $table->unsignedInteger('position')->default(0)->index();
            $table->timestamps();
        });

        Schema::create('modules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('track_id')->constrained('tracks')->cascadeOnDelete();
            $table->string('code', 24)->unique();
            $table->string('slug', 100)->unique();
            $table->string('title', 180);
            $table->unsignedTinyInteger('phase')->default(1)->index();
            $table->unsignedInteger('position')->default(0);
            $table->timestamps();

            $table->index(['track_id', 'position']);
        });

        Schema::create('lessons', function (Blueprint $table) {
            $table->id();
            $table->foreignId('module_id')->constrained('modules')->cascadeOnDelete();
            $table->string('code', 24)->unique();
            $table->string('slug', 120)->unique();
            $table->string('title', 200);
            $table->unsignedTinyInteger('difficulty')->default(1);
            $table->unsignedSmallInteger('est_minutes')->default(30);
            $table->unsignedInteger('version')->default(1);
            $table->string('status', 24)->default('published')->index();
            $table->timestamps();

            $table->index(['module_id', 'status']);
        });

        Schema::create('lesson_prerequisites', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lesson_id')->constrained('lessons')->cascadeOnDelete();
            $table->foreignId('required_lesson_id')->constrained('lessons')->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['lesson_id', 'required_lesson_id']);
        });

        Schema::create('lesson_sections', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lesson_id')->constrained('lessons')->cascadeOnDelete();
            $table->string('kind', 40)->index();
            $table->unsignedInteger('position')->default(0);
            $table->longText('body_md');
            $table->timestamps();

            $table->index(['lesson_id', 'position']);
        });

        Schema::create('glossary_terms', function (Blueprint $table) {
            $table->id();
            $table->string('term', 120)->unique();
            $table->string('translation', 160);
            $table->text('definition');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('glossary_terms');
        Schema::dropIfExists('lesson_sections');
        Schema::dropIfExists('lesson_prerequisites');
        Schema::dropIfExists('lessons');
        Schema::dropIfExists('modules');
        Schema::dropIfExists('tracks');
    }
};
