<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Hint extends Model
{
    use HasFactory;

    protected $fillable = ['challenge_id', 'position', 'cost', 'body'];

    public function challenge(): BelongsTo
    {
        return $this->belongsTo(Challenge::class);
    }

    public function unlocks(): HasMany
    {
        return $this->hasMany(HintUnlock::class);
    }
}
