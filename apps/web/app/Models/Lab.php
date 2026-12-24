<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Lab extends Model
{
    use HasFactory;

    protected $fillable = [
        'lesson_id',
        'slug',
        'runtime',
        'image',
        'cpu_limit',
        'mem_limit',
        'ttl_minutes',
        'network_profile',
    ];

    protected function casts(): array
    {
        return ['cpu_limit' => 'float'];
    }

    public function lesson(): BelongsTo
    {
        return $this->belongsTo(Lesson::class);
    }

    public function instances(): HasMany
    {
        return $this->hasMany(LabInstance::class);
    }
}
