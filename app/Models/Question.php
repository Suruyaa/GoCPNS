<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Question extends Model
{
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'category_id',
        'topic_id',
        'difficulty',
        'stem',
        'options',
        'correct_option',
        'tkp_scores',
        'explanation',
        'source_label',
        'is_tryout_pool',
        'is_published',
    ];

    /**
     * Answer keys, TKP scoring weights, and explanations MUST NEVER serialize by default.
     *
     * @var list<string>
     */
    protected $hidden = [
        'correct_option',
        'tkp_scores',
        'explanation',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'options' => 'array',
            'tkp_scores' => 'array',
            'is_tryout_pool' => 'boolean',
            'is_published' => 'boolean',
        ];
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function topic(): BelongsTo
    {
        return $this->belongsTo(Topic::class);
    }

    public function isTkp(): bool
    {
        if ($this->relationLoaded('category') && $this->category !== null) {
            return $this->category->slug === 'tkp';
        }

        return is_array($this->tkp_scores) && count($this->tkp_scores) > 0;
    }

    /**
     * Server-side only helper to identify the best option key (5-point option for TKP).
     */
    public function bestOption(): ?string
    {
        if ($this->isTkp() && is_array($this->tkp_scores) && count($this->tkp_scores) > 0) {
            $bestKey = null;
            $bestScore = -1;

            foreach ($this->tkp_scores as $key => $score) {
                $intScore = (int) $score;
                if ($intScore > $bestScore) {
                    $bestScore = $intScore;
                    $bestKey = strtoupper((string) $key);
                }
            }

            return $bestKey;
        }

        return $this->correct_option !== null ? strtoupper($this->correct_option) : null;
    }

    /**
     * Safe client-facing payload without any answer keys, TKP weights, or explanations.
     *
     * @return array{id:int,category_slug:string,topic_name:string,difficulty:string,stem:string,options:array<int,array{key:string,text:string}>}
     */
    public function publicPayload(): array
    {
        $normalizedOptions = [];
        foreach (($this->options ?? []) as $option) {
            if (is_array($option) && isset($option['key'], $option['text'])) {
                $normalizedOptions[] = [
                    'key' => strtoupper((string) $option['key']),
                    'text' => (string) $option['text'],
                ];
            }
        }

        return [
            'id' => (int) $this->id,
            'category_slug' => (string) ($this->category?->slug ?? ''),
            'topic_name' => (string) ($this->topic?->name ?? ''),
            'difficulty' => (string) $this->difficulty,
            'stem' => (string) $this->stem,
            'options' => $normalizedOptions,
        ];
    }
}
