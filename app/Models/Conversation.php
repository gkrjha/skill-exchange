<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Conversation extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'exchange_id'
    ];

    public function participants()
    {
        return $this->belongsToMany(User::class, 'participants');
    }

    public function messages()
    {
        return $this->hasMany(Message::class)->latest();
    }

    public function exchange()
    {
        return $this->belongsTo(Exchange::class);
    }

    public function addParticipant($userId)
    {
        return $this->participants()->syncWithoutDetaching([$userId]);
    }
}