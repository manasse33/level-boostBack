<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
class Contest extends Model
{
    protected $fillable = [
        'title', 'slug', 'description', 'type', 'objective', 'rules',
        'prizes', 'status', 'started_at', 'ended_at', 'winner_announced_at',
        'participation_count', 'voting_enabled', 'featured'
    ];

    protected $casts = [
        'rules' => 'array',
        'prizes' => 'array',
        'started_at' => 'datetime',
        'ended_at' => 'datetime',
        'winner_announced_at' => 'datetime',
        'voting_enabled' => 'boolean',
        'featured' => 'boolean',
    ];

    public function participants() {
        return $this->hasMany(ContestParticipant::class);
    }
}