<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
class ReportController extends Controller
{
    public function generate(Request $request, Order $order) {
        $validated = $request->validate([
            'period_start' => 'required|date',
            'period_end' => 'required|date|after:period_start',
            'type' => 'required|in:weekly,monthly,campaign,final',
        ]);

        // Récupérer les métriques des posts et campagnes
        $posts = Post::where('profile_id', $order->profile_id)
            ->whereBetween('published_at', [$validated['period_start'], $validated['period_end']])
            ->get();

        $campaigns = Campaign::where('profile_id', $order->profile_id)
            ->where('order_id', $order->id)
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
        ];

        $report = Report::create([
            'order_id' => $order->id,
            'profile_id' => $order->profile_id,
            'period_start' => $validated['period_start'],
            'period_end' => $validated['period_end'],
            'type' => $validated['type'],
            'metrics' => $metrics,
            'recommendations' => $this->generateRecommendations($metrics),
            'generated_at' => now(),
        ]);

        return response()->json($report, 201);
    }

    private function generateRecommendations(array $metrics) {
        $recommendations = [];

        if ($metrics['avg_engagement_rate'] < 2) {
            $recommendations[] = "Améliorer l'engagement avec plus de contenu interactif";
        }

        if ($metrics['total_reach'] < 5000) {
            $recommendations[] = "Augmenter le budget publicitaire pour élargir la portée";
        }

        return $recommendations;
    }
}
