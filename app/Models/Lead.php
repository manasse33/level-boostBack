<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Lead extends Model
{
    protected $fillable = [
        'name', 'email', 'phone', 'company', 'type', 'source',
        'status', 'notes', 'assigned_to', 'contacted_at', 
        'qualified_at', 'converted_at', 'metadata'
    ];

    protected $casts = [
        'metadata' => 'array',
        'contacted_at' => 'datetime',
        'qualified_at' => 'datetime',
        'converted_at' => 'datetime',
    ];
}