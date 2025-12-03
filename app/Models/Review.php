<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    use HasFactory;

    protected $fillable = [
        'exchange_id',
        'reviewer_id',
        'reviewed_id',
        'rating',
        'comment',
        'is_anonymous'
    ];

    protected $casts = [
        'is_anonymous' => 'boolean'
    ];

    public function exchange()
    {
        return $this->belongsTo(Exchange::class);
    }

    public function reviewer()
    {
        return $this->belongsTo(User::class, 'reviewer_id');
    }

    public function reviewed()
    {
        return $this->belongsTo(User::class, 'reviewed_id');
    }
}