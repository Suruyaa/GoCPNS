<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('study_materials', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained('categories')->cascadeOnDelete();
            $table->foreignId('topic_id')->nullable()->constrained('topics')->nullOnDelete();
            $table->string('slug', 160)->unique();
            $table->string('title', 200);
            $table->text('excerpt');
            $table->json('content_sections');
            $table->unsignedSmallInteger('reading_minutes')->default(5);
            $table->string('source_reference', 255)->nullable();
            $table->string('seo_title', 160);
            $table->string('seo_description', 320);
            $table->boolean('is_published')->default(true);
            $table->timestamps();

            $table->index(['category_id', 'is_published']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('study_materials');
    }
};
