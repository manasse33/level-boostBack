<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Order extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'user_id', 'profile_id', 'package_id', 'order_number', 
        'total_amount', 'payment_status', 'payment_method', 
        'payment_details', 'status', 'notes', 'started_at', 
        'completed_at', 'discount_amount', 'add_ons'
    ];

    protected $casts = [
        'payment_details' => 'array',
        'add_ons' => 'array',
        'total_amount' => 'decimal:2',
        'discount_amount' => 'decimal:2',
        'started_at' => 'datetime',
        'completed_at' => 'datetime',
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

    public function deliverables() {
        return $this->hasMany(Deliverable::class);
    }

    public function reports() {
        return $this->hasMany(Report::class);
    }
}