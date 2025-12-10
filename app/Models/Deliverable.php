<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
class Deliverable extends Model
{
    protected $fillable = [
        'order_id', 'type', 'title', 'description', 'file_path',
        'file_url', 'status', 'delivered_at', 'approved_at', 'notes'
    ];

    protected $casts = [
        'delivered_at' => 'datetime',
        'approved_at' => 'datetime',
    ];

    public function order() {
        return $this->belongsTo(Order::class);
    }
}
