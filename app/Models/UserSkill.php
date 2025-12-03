<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserSkill extends Model
{
    use HasFactory;

    protected $table = 'user_skills';

    protected $fillable = [
        'user_id',
        'skill_id',
        'type',
        'description',
        'level',
        'hours_available',
        'availability',
        'is_active'
    ];

    protected $casts = [
        'availability' => 'array',
        'is_active' => 'boolean'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function skill()
    {
        return $this->belongsTo(Skill::class);
    }

    public function requestedExchanges()
    {
        return $this->hasMany(Exchange::class, 'requested_skill_id');
    }

    public function offeredExchanges()
    {
        return $this->hasMany(Exchange::class, 'offered_skill_id');
    }

    public function getFormattedAvailabilityAttribute()
    {
        if (!$this->availability) {
            return 'Flexible';
        }

        $days = ['monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday'];
        $availableDays = [];

        foreach ($this->availability as $day => $times) {
            if ($times['available'] && in_array($day, $days)) {
                $availableDays[] = ucfirst($day) . ' ' . $times['start'] . '-' . $times['end'];
            }
        }

        return $availableDays ? implode(', ', $availableDays) : 'Not Available';
    }
}
