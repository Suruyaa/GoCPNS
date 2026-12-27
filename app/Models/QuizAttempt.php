<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class QuizAttempt extends Model
{
    use HasFactory;

    public const MODE_STAGE = 'stage';
    public const MODE_TRYOUT = 'tryout_cat';

    public const STATUS_IN_PROGRESS = 'in_progress';
    public const STATUS_COMPLETED = 'completed';
    public const STATUS_EXPIRED = 'expired';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'uuid',
        'user_id',
        'guest_token_hash',
        'mode',
        'topic_id',
        'question_ids',
        'status',
        'started_at',
        'expires_at',
        'completed_at',
        'total_questions',
        'correct_count',
        'score_twk',
        'score_tiu',
        'score_tkp',
        'score_total',
        'passed_passing_grade',
        'max_combo',
        'current_combo',
        'xp_earned',
        'stars',
    ];

    /**
     * @var list<string>
     */
    protected $hidden = [
        'guest_token_hash',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'question_ids' => 'array',
            'started_at' => 'datetime',
            'expires_at' => 'datetime',
            'completed_at' => 'datetime',
            'total_questions' => 'integer',
            'correct_count' => 'integer',
            'score_twk' => 'integer',
            'score_tiu' => 'integer',
            'score_tkp' => 'integer',
            'score_total' => 'integer',
            'passed_passing_grade' => 'boolean',
            'max_combo' => 'integer',
            'current_combo' => 'integer',
            'xp_earned' => 'integer',
            'stars' => 'integer',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'uuid';
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function topic(): BelongsTo
    {
        return $this->belongsTo(Topic::class);
    }

    public function answers(): HasMany
    {
        return $this->hasMany(AttemptAnswer::class, 'attempt_id');
    }

    public function isTryout(): bool
    {
        return $this->mode === self::MODE_TRYOUT;
    }

    public function isCompleted(): bool
    {
        return in_array($this->status, [self::STATUS_COMPLETED, self::STATUS_EXPIRED], true);
    }

    public function isExpired(int $graceSeconds = 0): bool
    {
        if ($this->expires_at === null) {
            return false;
        }

        return now()->gt($this->expires_at->copy()->addSeconds($graceSeconds));
    }

    public function remainingSeconds(): ?int
    {
        if ($this->expires_at === null) {
            return null;
        }

        return max(0, (int) now()->diffInSeconds($this->expires_at, false));
    }
}
