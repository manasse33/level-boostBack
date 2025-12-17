<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Profile extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'user_id', 'type', 'title', 'slug', 'description', 'category',
        'logo', 'cover_image', 'website', 'social_links', 'featured',
        'status', 'views_count', 'rating', 'meta_data'
    ];

    protected $casts = [
        'social_links' => 'array',
        'meta_data' => 'array',
        'featured' => 'boolean',
    ];

    public function user() {
        return $this->belongsTo(User::class);
    }

    public function posts() {
        return $this->hasMany(Post::class);
    }

    public function campaigns() {
        return $this->hasMany(Campaign::class);
    }
}
