<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Skill extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'icon',
        'category',
        'is_active'
    ];

    protected $casts = [
        'is_active' => 'boolean'
    ];

    public function users()
    {
        return $this->belongsToMany(User::class, 'user_skills')
                    ->withPivot('type', 'description', 'level', 'hours_available', 'availability', 'is_active')
                    ->withTimestamps();
    }

    public function offeredBy()
    {
        return $this->users()->wherePivot('type', 'offer');
    }

    public function wantedBy()
    {
        return $this->users()->wherePivot('type', 'want');
    }

    public function exchanges()
    {
        return $this->hasManyThrough(Exchange::class, UserSkill::class);
    }
}