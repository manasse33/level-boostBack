<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
class ContestWinnerAnnounced
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $contest;
    public $winner;

    public function __construct(Contest $contest, ContestParticipant $winner)
    {
        $this->contest = $contest;
        $this->winner = $winner;
    }
}
