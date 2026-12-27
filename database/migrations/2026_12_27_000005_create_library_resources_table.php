<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('library_resources', function (Blueprint $table) {
            $table->id();
            $table->string('slug', 191)->unique();
            $table->string('title', 255);
            $table->string('original_filename', 255);
            $table->string('relative_path', 500);
            $table->string('category_slug', 40)->index();
            $table->string('format_type', 30)->index();
            $table->string('mime_type', 120);
            $table->unsignedBigInteger('file_size_bytes')->default(0);
            $table->char('sha256_hash', 64)->index();
            $table->text('text_excerpt')->nullable();
            $table->unsignedInteger('page_count')->nullable();
            $table->boolean('is_published')->default(true);
            $table->timestamps();

            $table->index(['category_slug', 'format_type', 'is_published'], 'library_cat_fmt_pub_idx');
            $table->index('title');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('library_resources');
    }
};
