<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'slug',
        'name',
        'short_name',
        'description',
        'passing_grade',
        'question_count_tryout',
        'accent_hex',
        'seo_title',
        'seo_description',
        'sort_order',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'passing_grade' => 'integer',
            'question_count_tryout' => 'integer',
            'sort_order' => 'integer',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function topics(): HasMany
    {
        return $this->hasMany(Topic::class)->orderBy('stage_number');
    }

    public function questions(): HasMany
    {
        return $this->hasMany(Question::class);
    }

    public function studyMaterials(): HasMany
    {
        return $this->hasMany(StudyMaterial::class);
    }

    public function materials(): HasMany
    {
        return $this->studyMaterials();
    }
}
