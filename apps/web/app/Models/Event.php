<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Event extends Model
{
    use HasFactory;

    protected $fillable = ['title', 'starts_at', 'ends_at', 'scoring_mode', 'freeze_at'];

    protected function casts(): array
    {
        return [
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
            'freeze_at' => 'datetime',
        ];
    }

    public function eventChallenges(): HasMany
    {
        return $this->hasMany(EventChallenge::class);
    }

    public function challenges(): BelongsToMany
    {
        return $this->belongsToMany(Challenge::class, 'event_challenges')->withPivot('points')->withTimestamps();
    }
}
