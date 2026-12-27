<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'username',
        'email',
        'password',
        'xp',
        'level',
        'rank_title',
        'current_streak',
        'longest_streak',
        'last_played_date',
    ];

    /**
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'xp' => 'integer',
            'level' => 'integer',
            'current_streak' => 'integer',
            'longest_streak' => 'integer',
            'last_played_date' => 'date',
        ];
    }

    public function attempts(): HasMany
    {
        return $this->hasMany(QuizAttempt::class);
    }

    public function badges(): BelongsToMany
    {
        return $this->belongsToMany(Badge::class, 'user_badges')
            ->withPivot('unlocked_at')
            ->withTimestamps();
    }

    /**
     * Progress metadata for XP bars in navbar, HUD, and profile views.
     *
     * @return array{level:int,rank_title:string,current_xp:int,level_floor_xp:int,next_level_xp:int,xp_in_level:int,xp_needed:int,progress_percent:int}
     */
    public function xpProgress(): array
    {
        $xp = max(0, (int) $this->xp);
        $level = max(1, (int) $this->level);
        $floorXp = ($level - 1) * 250;
        $nextXp = $level * 250;
        $inLevel = max(0, $xp - $floorXp);
        $span = max(1, $nextXp - $floorXp);
        $percent = min(100, (int) round(($inLevel / $span) * 100));

        return [
            'level' => $level,
            'rank_title' => $this->rank_title ?: 'Calon Pejuang',
            'current_xp' => $xp,
            'level_floor_xp' => $floorXp,
            'next_level_xp' => $nextXp,
            'xp_in_level' => $inLevel,
            'xp_needed' => max(0, $nextXp - $xp),
            'progress_percent' => $percent,
        ];
    }
}
