<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Appointment extends Model
{
    protected $fillable = [
        'match_id',
        'proposed_date',
        'activity',
        'report',
        'notes',
    ];

    protected $casts = [
        'proposed_date' => 'datetime',
    ];

    public function match(): BelongsTo
    {
        return $this->belongsTo(ParticipantMatch::class, 'match_id');
    }
}
