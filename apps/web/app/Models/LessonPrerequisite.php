<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LessonPrerequisite extends Model
{
    use HasFactory;

    protected $fillable = ['lesson_id', 'required_lesson_id'];

    public function lesson(): BelongsTo
    {
        return $this->belongsTo(Lesson::class, 'lesson_id');
    }

    public function requiredLesson(): BelongsTo
    {
        return $this->belongsTo(Lesson::class, 'required_lesson_id');
    }
}
