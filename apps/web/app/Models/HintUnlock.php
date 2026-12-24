<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HintUnlock extends Model
{
    use HasFactory;

    protected $fillable = ['hint_id', 'user_id'];

    public function hint(): BelongsTo
    {
        return $this->belongsTo(Hint::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
