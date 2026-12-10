<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ParticipantMatch extends Model
{
    protected $table = 'matches';

    protected $fillable = [
        'help_seeker_id',
        'buddy_id',
        'employee_id',
        'matched_at',
        'reason',
        'ended_at',
        'end_reason',
    ];

    protected $casts = [
        'matched_at' => 'datetime',
        'ended_at' => 'datetime',
    ];

    public function helpSeeker(): BelongsTo
    {
        return $this->belongsTo(Participant::class, 'help_seeker_id');
    }

    public function buddy(): BelongsTo
    {
        return $this->belongsTo(Participant::class, 'buddy_id');
    }

    public function employee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'employee_id');
    }

    public function appointments(): HasMany
    {
        return $this->hasMany(Appointment::class, 'match_id');
    }
}
