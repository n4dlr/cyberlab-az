<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ReviewCard extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'question_id', 'due_at', 'interval_days', 'ease'];

    protected function casts(): array
    {
        return [
            'due_at' => 'datetime',
            'ease' => 'float',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function question(): BelongsTo
    {
        return $this->belongsTo(Question::class);
    }
}
