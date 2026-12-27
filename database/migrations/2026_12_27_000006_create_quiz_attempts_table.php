<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('quiz_attempts', function (Blueprint $table) {
            $table->id();
            $table->char('uuid', 36)->unique();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->char('guest_token_hash', 64)->nullable()->index();
            $table->string('mode', 20)->index();
            $table->foreignId('topic_id')->nullable()->constrained('topics')->nullOnDelete();
            $table->json('question_ids');
            $table->string('status', 20)->default('in_progress')->index();
            $table->timestamp('started_at');
            $table->timestamp('expires_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->unsignedSmallInteger('total_questions')->default(0);
            $table->unsignedSmallInteger('correct_count')->default(0);
            $table->unsignedSmallInteger('score_twk')->default(0);
            $table->unsignedSmallInteger('score_tiu')->default(0);
            $table->unsignedSmallInteger('score_tkp')->default(0);
            $table->unsignedSmallInteger('score_total')->default(0);
            $table->boolean('passed_passing_grade')->default(false);
            $table->unsignedSmallInteger('max_combo')->default(0);
            $table->unsignedSmallInteger('current_combo')->default(0);
            $table->unsignedInteger('xp_earned')->default(0);
            $table->unsignedTinyInteger('stars')->default(0);
            $table->timestamps();

            $table->index(['user_id', 'status', 'completed_at'], 'attempts_user_status_completed_idx');
            $table->index(['guest_token_hash', 'status'], 'attempts_guest_status_idx');
            $table->index(['mode', 'status', 'completed_at'], 'attempts_mode_status_completed_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('quiz_attempts');
    }
};
