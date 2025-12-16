<?php

namespace App\Models;

// AJOUTER CES IMPORTS ICI :
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class User extends Authenticatable
{
    // HasApiTokens est crucial pour Sanctum (React)
    use HasApiTokens, HasFactory, Notifiable, SoftDeletes;

    protected $fillable = [
        'name', 
        'email', 
        'phone', 
        'password', 
        'role', 
        'status', 
        'avatar', 
        'bio', 
        'location', 
        'language'
    ];

    protected $hidden = [
        'password', 
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    // Relations
    public function profiles() {
        return $this->hasMany(Profile::class);
    }

    public function orders() {
        return $this->hasMany(Order::class);
    }

    public function subscriptions() {
        return $this->hasMany(Subscription::class);
    }
}