<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Participant extends Model
{
    protected $fillable = [
        'user_id',
        'address',
        'phone_number',
        'age',
        'description',
        'region_id',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function region(): BelongsTo
    {
        return $this->belongsTo(Region::class);
    }

    public function hobbies(): BelongsToMany
    {
        return $this->belongsToMany(Hobby::class, 'participant_hobby')
            ->withTimestamps();
    }

    public function helpSeekerMatches()
    {
        return $this->hasMany(ParticipantMatch::class, 'help_seeker_id');
    }

    public function buddyMatches()
    {
        return $this->hasMany(ParticipantMatch::class, 'buddy_id');
    }
}
