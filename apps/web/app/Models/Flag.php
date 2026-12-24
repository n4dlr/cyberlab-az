<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Flag extends Model
{
    use HasFactory;

    protected $fillable = ['challenge_id', 'user_id', 'flag_hmac', 'issued_at'];

    protected $hidden = ['flag_hmac'];

    protected function casts(): array
    {
        return ['issued_at' => 'datetime'];
    }

    public function challenge(): BelongsTo
    {
        return $this->belongsTo(Challenge::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
