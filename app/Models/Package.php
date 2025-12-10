<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
class Package extends Model
{
    protected $fillable = [
        'name', 'slug', 'type', 'price', 'description', 'features',
        'duration_days', 'posts_count', 'stories_count', 'video_included',
        'photo_session_included', 'ad_budget_suggested', 'priority',
        'active', 'special_offer'
    ];

    protected $casts = [
        'features' => 'array',
        'price' => 'decimal:2',
        'ad_budget_suggested' => 'decimal:2',
        'video_included' => 'boolean',
        'photo_session_included' => 'boolean',
        'active' => 'boolean',
    ];

    public function orders() {
        return $this->hasMany(Order::class);
    }
}