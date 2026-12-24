<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Track extends Model
{
    use HasFactory;

    protected $fillable = ['slug', 'title', 'description', 'position'];

    public function modules(): HasMany
    {
        return $this->hasMany(Module::class)->orderBy('position');
    }
}
