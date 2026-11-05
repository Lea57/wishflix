<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Platform extends Model
{
    public function games(): BelongsToMany
    {
        return $this->belongsToMany(Game::class);
    }
}
