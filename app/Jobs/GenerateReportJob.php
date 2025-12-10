<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
class GenerateReportJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $order;
    protected $reportType;
    protected $periodStart;
    protected $periodEnd;

    public function __construct(Order $order, string $reportType, $periodStart, $periodEnd)
    {
        $this->order = $order;
        $this->reportType = $reportType;
        $this->periodStart = $periodStart;
        $this->periodEnd = $periodEnd;
    }

    public function handle()
    {
        $posts = Post::where('profile_id', $this->order->profile_id)
            ->whereBetween('published_at', [$this->periodStart, $this->periodEnd])
            ->get();

        $campaigns = Campaign::where('profile_id', $this->order->profile_id)
            ->where('order_id', $this->order->id)
            ->get();

        $metrics = [
            'total_posts' => $posts->count(),
            'total_reach' => $posts->sum('views_count'),
            'total_engagement' => $posts->sum('likes_count') + $posts->sum('shares_count'),
            'total_ad_spend' => $campaigns->sum('spent'),
            'avg_engagement_rate' => $posts->avg(function($post) {
                return $post->views_count > 0 
                    ? (($post->likes_count + $post->shares_count) / $post->views_count) * 100 
                    : 0;
            }),
            'top_posts' => $posts->sortByDesc('views_count')->take(5)->values(),
        ];

        $report = Report::create([
            'order_id' => $this->order->id,
            'profile_id' => $this->order->profile_id,
            'period_start' => $this->periodStart,
            'period_end' => $this->periodEnd,
            'type' => $this->reportType,
            'metrics' => $metrics,
            'recommendations' => $this->generateRecommendations($metrics),
            'generated_at' => now(),
        ]);

        // Notification au client
        $this->order->user->notify(new ReportGeneratedNotification($report));
    }

    private function generateRecommendations(array $metrics)
    {
        $recommendations = [];

        if ($metrics['avg_engagement_rate'] < 2) {
            $recommendations[] = [
                'type' => 'engagement',
                'message' => "Taux d'engagement faible. Essayez plus de contenu interactif (sondages, questions).",
                'priority' => 'high'
            ];
        }

        if ($metrics['total_reach'] < 5000) {
            $recommendations[] = [
                'type' => 'reach',
                'message' => "Portée limitée. Augmentez le budget publicitaire ou postez aux heures de pointe.",
                'priority' => 'medium'
            ];
        }

        if ($metrics['total_posts'] < 10) {
            $recommendations[] = [
                'type' => 'frequency',
                'message' => "Fréquence de publication faible. Visez 3-4 posts par semaine minimum.",
                'priority' => 'medium'
            ];
        }

        return $recommendations;
    }
}