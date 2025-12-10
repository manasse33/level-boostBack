<?php

namespace App\services;
class MetricsService
{
    public static function calculateEngagementRate(Post $post): float
    {
        if ($post->views_count === 0) return 0;

        $engagement = $post->likes_count + $post->shares_count + 
                     ($post->engagement_data['comments_count'] ?? 0);

        return ($engagement / $post->views_count) * 100;
    }

    public static function calculateROAS(Campaign $campaign): float
    {
        if ($campaign->spent === 0) return 0;

        $revenue = $campaign->metrics['revenue'] ?? 0;
        return $revenue / $campaign->spent;
    }

    public static function getProfilePerformance(Profile $profile, $startDate, $endDate)
    {
        $posts = Post::where('profile_id', $profile->id)
            ->whereBetween('published_at', [$startDate, $endDate])
            ->get();

        return [
            'total_posts' => $posts->count(),
            'total_reach' => $posts->sum('views_count'),
            'total_engagement' => $posts->sum('likes_count') + $posts->sum('shares_count'),
            'avg_engagement_rate' => $posts->avg(fn($p) => self::calculateEngagementRate($p)),
            'best_post' => $posts->sortByDesc('views_count')->first(),
            'growth_rate' => self::calculateGrowthRate($profile, $startDate, $endDate),
        ];
    }

    private static function calculateGrowthRate(Profile $profile, $startDate, $endDate)
    {
        $previousPeriod = Post::where('profile_id', $profile->id)
            ->whereBetween('published_at', [
                $startDate->copy()->subDays($endDate->diffInDays($startDate)),
                $startDate
            ])
            ->sum('views_count');

        $currentPeriod = Post::where('profile_id', $profile->id)
            ->whereBetween('published_at', [$startDate, $endDate])
            ->sum('views_count');

        if ($previousPeriod === 0) return 0;

        return (($currentPeriod - $previousPeriod) / $previousPeriod) * 100;
    }
}