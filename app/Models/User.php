<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'bio',
        'location',
        'latitude',
        'longitude',
        'profile_photo',
        'points',
        'is_verified',
        'is_active'
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'is_active' => 'boolean',
        'is_verified' => 'boolean',
    ];

    public function skills()
    {
        return $this->belongsToMany(Skill::class, 'user_skills')
                    ->withPivot('type', 'description', 'level', 'hours_available', 'availability', 'is_active')
                    ->withTimestamps();
    }

    public function offeredSkills()
    {
        return $this->skills()->wherePivot('type', 'offer');
    }

    public function wantedSkills()
    {
        return $this->skills()->wherePivot('type', 'want');
    }

    public function exchangesAsRequester()
    {
        return $this->hasMany(Exchange::class, 'requester_id');
    }

    public function exchangesAsProvider()
    {
        return $this->hasMany(Exchange::class, 'provider_id');
    }

    public function exchanges()
    {
        return $this->exchangesAsRequester->merge($this->exchangesAsProvider);
    }

    public function reviewsGiven()
    {
        return $this->hasMany(Review::class, 'reviewer_id');
    }

    public function reviewsReceived()
    {
        return $this->hasMany(Review::class, 'reviewed_id');
    }

    public function averageRating()
    {
        return $this->reviewsReceived()->avg('rating') ?? 0;
    }

    public function badges()
    {
        return $this->belongsToMany(Badge::class)->withTimestamps();
    }

    public function conversations()
    {
        return $this->belongsToMany(Conversation::class, 'participants');
    }

    public function messages()
    {
        return $this->hasMany(Message::class);
    }

    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    public function isModerator()
    {
        return $this->role === 'moderator' || $this->isAdmin();
    }

    public function getProfilePhotoUrlAttribute()
    {
        return $this->profile_photo 
            ? asset('storage/' . $this->profile_photo)
            : 'https://ui-avatars.com/api/?name=' . urlencode($this->name) . '&color=7F9CF5&background=EBF4FF';
    }
}