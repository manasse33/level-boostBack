<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
class DashboardController extends Controller
{
    public function index() {
        $user = auth()->user();
        
        $stats = [
            'total_profiles' => Profile::where('user_id', $user->id)->count(),
            'active_orders' => Order::where('user_id', $user->id)
                ->whereIn('status', ['pending', 'in_progress'])
                ->count(),
            'total_spent' => Order::where('user_id', $user->id)
                ->where('payment_status', 'paid')
                ->sum('total_amount'),
            'active_subscriptions' => Subscription::where('user_id', $user->id)
                ->where('status', 'active')
                ->count(),
        ];

        $recent_orders = Order::where('user_id', $user->id)
            ->with(['package', 'profile'])
            ->latest()
            ->take(5)
            ->get();

        $recent_posts = Post::whereHas('profile', fn($q) => $q->where('user_id', $user->id))
            ->with('profile')
            ->where('status', 'published')
            ->latest('published_at')
            ->take(10)
            ->get();

        return response()->json([
            'stats' => $stats,
            'recent_orders' => $recent_orders,
            'recent_posts' => $recent_posts,
        ]);
    }

    public function adminStats() {
        $stats = [
            'total_users' => User::count(),
            'total_profiles' => Profile::count(),
            'total_orders' => Order::count(),
            'revenue_this_month' => Order::where('payment_status', 'paid')
                ->whereMonth('created_at', now()->month)
                ->sum('total_amount'),
            'active_campaigns' => Campaign::where('status', 'active')->count(),
            'active_contests' => Contest::where('status', 'active')->count(),
            'new_leads_this_week' => Lead::where('created_at', '>=', now()->subWeek())->count(),
            'conversion_rate' => Lead::where('status', 'won')->count() / max(Lead::count(), 1) * 100,
        ];

        $recent_orders = Order::with(['user', 'package'])
            ->latest()
            ->take(10)
            ->get();

        $top_packages = Package::withCount('orders')
            ->orderBy('orders_count', 'desc')
            ->take(5)
            ->get();

        return response()->json([
            'stats' => $stats,
            'recent_orders' => $recent_orders,
            'top_packages' => $top_packages,
        ]);
    }
}
