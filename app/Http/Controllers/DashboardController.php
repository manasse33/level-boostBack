<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

// Models (⚠️ indispensables)
use App\Models\User;
use App\Models\Profile;
use App\Models\Order;
use App\Models\Subscription;
use App\Models\Post;
use App\Models\Campaign;
use App\Models\Contest;
use App\Models\Lead;
use App\Models\Package;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if (!$user) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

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
            ->limit(5)
            ->get();

        $recent_posts = Post::whereHas('profile', function ($query) use ($user) {
                $query->where('user_id', $user->id);
            })
            ->with('profile')
            ->where('status', 'published')
            ->orderByDesc('published_at')
            ->limit(10)
            ->get();

        return response()->json([
            'stats' => $stats,
            'recent_orders' => $recent_orders,
            'recent_posts' => $recent_posts,
        ]);
    }

    public function adminStats()
    {
        $now = Carbon::now();

        $totalLeads = Lead::count();
        $wonLeads = Lead::where('status', 'won')->count();

        $stats = [
            'total_users' => User::count(),
            'total_profiles' => Profile::count(),
            'total_orders' => Order::count(),

            'revenue_this_month' => Order::where('payment_status', 'paid')
                ->whereBetween('created_at', [
                    $now->copy()->startOfMonth(),
                    $now->copy()->endOfMonth()
                ])
                ->sum('total_amount'),

            'active_campaigns' => Campaign::where('status', 'active')->count(),
            'active_contests' => Contest::where('status', 'active')->count(),

            'new_leads_this_week' => Lead::where('created_at', '>=', $now->copy()->subWeek())->count(),

            'conversion_rate' => $totalLeads > 0
                ? round(($wonLeads / $totalLeads) * 100, 2)
                : 0,
        ];

        $recent_orders = Order::with(['user', 'package'])
            ->latest()
            ->limit(10)
            ->get();

        $top_packages = Package::withCount('orders')
            ->orderByDesc('orders_count')
            ->limit(5)
            ->get();

        return response()->json([
            'stats' => $stats,
            'recent_orders' => $recent_orders,
            'top_packages' => $top_packages,
        ]);
    }
}
