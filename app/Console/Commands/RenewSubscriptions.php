<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
class RenewSubscriptions extends Command
{
    protected $signature = 'subscriptions:renew';
    protected $description = 'Renew expiring subscriptions';

    public function handle()
    {
        dispatch(new RenewSubscriptionsJob());
        $this->info('Subscription renewal job dispatched.');
    }
}
