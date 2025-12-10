<?php

namespace App\Listeners;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
class NotifyContestWinner
{
    public function handle(ContestWinnerAnnounced $event)
    {
        $event->winner->user->notify(new ContestWinnerNotification($event->contest));

        // Publier sur les réseaux sociaux
        // SocialMediaService::announceWinner($event->contest, $event->winner);
    }
}