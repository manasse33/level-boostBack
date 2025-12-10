<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
class Campaign extends Model
{
    protected $fillable = [
        'profile_id', 'order_id', 'name', 'type', 'budget', 'spent',
        'platform', 'targeting', 'status', 'started_at', 'ended_at',
        'metrics'
    ];

    protected $casts = [
        'budget' => 'decimal:2',
        'spent' => 'decimal:2',
        'targeting' => 'array',
        'metrics' => 'array',
        'started_at' => 'datetime',
        'ended_at' => 'datetime',
    ];

    public function profile() {
        return $this->belongsTo(Profile::class);
    }

    public function order() {
        return $this->belongsTo(Order::class);
    }
}