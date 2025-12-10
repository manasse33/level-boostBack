<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class Kernel extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:kernel';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */

    protected function schedule(Schedule $schedule)
{
    // Publier les posts programmés toutes les 10 minutes
    $schedule->command('posts:publish-scheduled')->everyTenMinutes();
    
    // Renouveler les abonnements quotidiennement
    $schedule->command('subscriptions:renew')->daily();
    
    // Envoyer les rapports hebdomadaires le lundi
    $schedule->command('reports:send-weekly')->weeklyOn(1, '9:00');
    
    // Nettoyer les données anciennes
    $schedule->command('model:prune')->daily();
}
    public function handle()
    {
        //
    }
}
