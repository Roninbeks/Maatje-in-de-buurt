<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Hobby extends Model
{
    protected $fillable = [
        'name',
    ];

    public function participants(): BelongsToMany
    {
        return $this->belongsToMany(Participant::class, 'participant_hobby')
            ->withTimestamps();
    }
}

