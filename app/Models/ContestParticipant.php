<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContestParticipant extends Model
{
    protected $fillable = [
        'contest_id', 'user_id', 'profile_id', 'submission_data',
        'votes_count', 'status', 'rank'
    ];

    protected $casts = [
        'submission_data' => 'array',
    ];

    public function contest() {
        return $this->belongsTo(Contest::class);
    }

    public function user() {
        return $this->belongsTo(User::class);
    }

    public function profile() {
        return $this->belongsTo(Profile::class);
    }
}