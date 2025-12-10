<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
class SendWeeklyReportsJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function handle()
    {
        $orders = Order::where('status', 'in_progress')
            ->with(['user', 'profile'])
            ->get();

        foreach ($orders as $order) {
            dispatch(new GenerateReportJob(
                $order,
                'weekly',
                now()->subWeek(),
                now()
            ));
        }
    }
}