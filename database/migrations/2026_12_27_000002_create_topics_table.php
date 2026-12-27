<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('topics', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained('categories')->cascadeOnDelete();
            $table->string('slug', 100);
            $table->string('name', 150);
            $table->unsignedSmallInteger('stage_number')->default(1);
            $table->text('summary');
            $table->string('seo_title', 160);
            $table->string('seo_description', 320);
            $table->unsignedSmallInteger('estimated_minutes')->default(10);
            $table->boolean('is_published')->default(true)->index();
            $table->timestamps();

            $table->unique(['category_id', 'slug']);
            $table->index(['category_id', 'stage_number']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('topics');
    }
};
