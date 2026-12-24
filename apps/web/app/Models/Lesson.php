<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Lesson extends Model
{
    use HasFactory;

    protected $fillable = [
        'module_id',
        'code',
        'slug',
        'title',
        'difficulty',
        'est_minutes',
        'version',
        'status',
    ];

    public function module(): BelongsTo
    {
        return $this->belongsTo(Module::class);
    }

    public function sections(): HasMany
    {
        return $this->hasMany(LessonSection::class)->orderBy('position');
    }

    public function prerequisites(): BelongsToMany
    {
        return $this->belongsToMany(
            Lesson::class,
            'lesson_prerequisites',
            'lesson_id',
            'required_lesson_id'
        )->withTimestamps();
    }

    public function prerequisiteLinks(): HasMany
    {
        return $this->hasMany(LessonPrerequisite::class, 'lesson_id');
    }

    public function requiredBy(): BelongsToMany
    {
        return $this->belongsToMany(
            Lesson::class,
            'lesson_prerequisites',
            'required_lesson_id',
            'lesson_id'
        )->withTimestamps();
    }

    public function quiz(): HasOne
    {
        return $this->hasOne(Quiz::class);
    }

    public function labs(): HasMany
    {
        return $this->hasMany(Lab::class);
    }

    public function challenges(): HasMany
    {
        return $this->hasMany(Challenge::class);
    }

    public function progress(): HasMany
    {
        return $this->hasMany(Progress::class);
    }

    public function notes(): HasMany
    {
        return $this->hasMany(Note::class);
    }

    public function bookmarks(): HasMany
    {
        return $this->hasMany(Bookmark::class);
    }
}
