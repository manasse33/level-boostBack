<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Post extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'profile_id', 'user_id', 'type', 'title', 'content', 'media',
        'status', 'published_at', 'scheduled_at', 'platform', 
        'engagement_data', 'views_count', 'likes_count', 'shares_count'
    ];

    protected $casts = [
        'media' => 'array',
        'engagement_data' => 'array',
        'published_at' => 'datetime',
        'scheduled_at' => 'datetime',
    ];

    public function profile() {
        return $this->belongsTo(Profile::class);
    }

    public function user() {
        return $this->belongsTo(User::class);
    }
}
