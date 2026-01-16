<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SurveyTemplate extends Model
{
    use HasFactory;

    protected $fillable = ['title', 'description', 'is_active'];

    public function teachers(): BelongsToMany
    {
        return $this->belongsToMany(Teacher::class, 'survey_template_teacher')
                    ->withTimestamps();
    }

    public function sections(): HasMany
    {
        return $this->hasMany(Section::class)->orderBy('order');
    }

    public function responses(): HasMany
    {
        return $this->hasMany(Response::class);
    }

    public function questions()
    {
        return $this->hasManyThrough(Question::class, Section::class);
    }
}