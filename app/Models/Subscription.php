<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
class Subscription extends Model
{
    protected $fillable = [
        'user_id', 'profile_id', 'package_id', 'status', 'price',
        'billing_cycle', 'started_at', 'expires_at', 'cancelled_at',
        'auto_renew'
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'started_at' => 'datetime',
        'expires_at' => 'datetime',
        'cancelled_at' => 'datetime',
        'auto_renew' => 'boolean',
    ];

    public function user() {
        return $this->belongsTo(User::class);
    }

    public function profile() {
        return $this->belongsTo(Profile::class);
    }

    public function package() {
        return $this->belongsTo(Package::class);
    }
}
