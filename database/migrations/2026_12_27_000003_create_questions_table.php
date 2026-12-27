<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('questions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained('categories')->cascadeOnDelete();
            $table->foreignId('topic_id')->constrained('topics')->cascadeOnDelete();
            $table->string('difficulty', 20)->default('sedang');
            $table->text('stem');
            $table->json('options');
            $table->char('correct_option', 1)->nullable();
            $table->json('tkp_scores')->nullable();
            $table->text('explanation');
            $table->string('source_label', 191)->nullable();
            $table->boolean('is_tryout_pool')->default(false);
            $table->boolean('is_published')->default(true);
            $table->timestamps();

            $table->index(['category_id', 'is_tryout_pool', 'is_published'], 'questions_tryout_pool_idx');
            $table->index(['topic_id', 'is_published'], 'questions_topic_pub_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('questions');
    }
};
