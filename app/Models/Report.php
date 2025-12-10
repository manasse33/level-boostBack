<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Report extends Model
{
    protected $fillable = [
        'order_id', 'profile_id', 'period_start', 'period_end',
        'metrics', 'recommendations', 'type', 'generated_at'
    ];

    protected $casts = [
        'metrics' => 'array',
        'recommendations' => 'array',
        'period_start' => 'datetime',
        'period_end' => 'datetime',
        'generated_at' => 'datetime',
    ];

    public function order() {
        return $this->belongsTo(Order::class);
    }

    public function profile() {
        return $this->belongsTo(Profile::class);
    }
}