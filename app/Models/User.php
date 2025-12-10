<?php

// ============================================================================
// MODELS - app/Models/
// ============================================================================

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

// User.php - Utilisateurs de la plateforme
class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, SoftDeletes;

    protected $fillable = [
        'name', 'email', 'phone', 'password', 'role', 'status', 
        'avatar', 'bio', 'location', 'language'
    ];

    protected $hidden = ['password', 'remember_token'];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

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