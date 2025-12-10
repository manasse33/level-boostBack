<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class SendWeeklyReports extends Command
{
    protected $signature = 'reports:send-weekly';
    protected $description = 'Send weekly reports to clients';

    public function handle()
    {
        dispatch(new SendWeeklyReportsJob());
        $this->info('Weekly reports job dispatched.');
    }
}