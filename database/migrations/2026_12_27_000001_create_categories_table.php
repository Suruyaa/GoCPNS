<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('slug', 40)->unique();
            $table->string('name', 120);
            $table->string('short_name', 20);
            $table->text('description');
            $table->unsignedSmallInteger('passing_grade')->nullable();
            $table->unsignedSmallInteger('question_count_tryout')->default(0);
            $table->string('accent_hex', 10)->default('#1E3A5F');
            $table->string('seo_title', 160);
            $table->string('seo_description', 320);
            $table->unsignedSmallInteger('sort_order')->default(0)->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('categories');
    }
};
