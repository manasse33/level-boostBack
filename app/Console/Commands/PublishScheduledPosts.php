<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class PublishScheduledPosts extends Command
{
    protected $signature = 'posts:publish-scheduled';
    protected $description = 'Publish scheduled posts';

    public function handle()
    {
        dispatch(new PublishScheduledPostsJob());
        $this->info('Scheduled posts publishing job dispatched.');
    }
}
