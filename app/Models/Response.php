<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Response extends Model
{
    use HasFactory;

    protected $fillable = [
        'survey_template_id', 
        'teacher_id', 
        'respondent_email', 
        'respondent_name',
        'submitted_at'
    ];

    protected $casts = [
        'submitted_at' => 'datetime',
    ];

    public function surveyTemplate()
    {
        return $this->belongsTo(SurveyTemplate::class);
    }

    public function teacher()
    {
        return $this->belongsTo(Teacher::class);
    }

    public function answers(): HasMany
    {
        return $this->hasMany(Answer::class);
    }

    public function markAsSubmitted()
    {
        $this->update(['submitted_at' => now()]);
    }

    public function isSubmitted()
    {
        return !is_null($this->submitted_at);
    }
}