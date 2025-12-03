<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Exchange extends Model
{
    use HasFactory;

    protected $fillable = [
        'requester_id',
        'provider_id',
        'requested_skill_id',
        'offered_skill_id',
        'status',
        'proposed_date',
        'duration_minutes',
        'message',
        'notes',
        'is_public'
    ];

    protected $casts = [
        'proposed_date' => 'datetime',
        'is_public' => 'boolean'
    ];

    public function requester()
    {
        return $this->belongsTo(User::class, 'requester_id');
    }

    public function provider()
    {
        return $this->belongsTo(User::class, 'provider_id');
    }

    public function requestedSkill()
    {
        return $this->belongsTo(UserSkill::class, 'requested_skill_id');
    }

    public function offeredSkill()
    {
        return $this->belongsTo(UserSkill::class, 'offered_skill_id');
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    public function conversation()
    {
        return $this->hasOne(Conversation::class);
    }

    public function getOtherParty(User $user)
    {
        return $user->id === $this->requester_id ? $this->provider : $this->requester;
    }

    public function canReview(User $user)
    {
        if (!$this->status === 'completed') {
            return false;
        }

        if ($this->reviews()->where('reviewer_id', $user->id)->exists()) {
            return false;
        }

        return $user->id === $this->requester_id || $user->id === $this->provider_id;
    }
}
