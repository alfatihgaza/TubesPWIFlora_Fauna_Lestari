<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StoryProgress extends Model
{
    use HasFactory;

    protected $table = 'story_progresses';

    protected $fillable = [
        'user_id',
        'story_slug',
        'story_title',
        'is_completed',
        'quiz_score',
        'correct_answers',
        'total_questions',
    ];

    protected $casts = [
        'is_completed' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}