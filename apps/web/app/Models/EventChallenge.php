<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EventChallenge extends Model
{
    use HasFactory;

    protected $fillable = ['event_id', 'challenge_id', 'points'];

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }

    public function challenge(): BelongsTo
    {
        return $this->belongsTo(Challenge::class);
    }
}
