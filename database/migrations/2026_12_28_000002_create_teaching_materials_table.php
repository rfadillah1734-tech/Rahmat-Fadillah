<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('teaching_materials', function (Blueprint $table) {
            $table->id();
            $table->foreignId('study_program_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('type', 30);
            $table->unsignedSmallInteger('semester');
            $table->string('author');
            $table->text('description')->nullable();
            $table->string('file_path');
            $table->unsignedBigInteger('file_size');
            $table->unsignedBigInteger('download_count')->default(0);
            $table->boolean('is_published')->default(false);
            $table->timestamps();

            $table->index(['is_published', 'study_program_id', 'type', 'semester'], 'tm_filter_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('teaching_materials');
    }
};
