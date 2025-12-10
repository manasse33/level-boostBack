<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
class SubscriptionController extends Controller
{
    public function index(Request $request) {
        $subscriptions = Subscription::with(['user', 'profile', 'package'])
            ->when($request->user_id, fn($q) => $q->where('user_id', $request->user_id))
            ->when($request->status, fn($q) => $q->where('status', $request->status))
            ->latest()
            ->paginate(20);

        return response()->json($subscriptions);
    }

    public function store(Request $request) {
        $validated = $request->validate([
            'profile_id' => 'required|exists:profiles,id',
            'package_id' => 'required|exists:packages,id',
            'billing_cycle' => 'required|in:monthly,quarterly,yearly',
        ]);

        $package = Package::findOrFail($validated['package_id']);
        
        $multiplier = match($validated['billing_cycle']) {
            'monthly' => 1,
            'quarterly' => 3,
            'yearly' => 12,
        };

        $expiresAt = match($validated['billing_cycle']) {
            'monthly' => now()->addMonth(),
            'quarterly' => now()->addMonths(3),
            'yearly' => now()->addYear(),
        };

        $subscription = Subscription::create([
            'user_id' => auth()->id(),
            'profile_id' => $validated['profile_id'],
            'package_id' => $validated['package_id'],
            'price' => $package->price * $multiplier,
            'billing_cycle' => $validated['billing_cycle'],
            'status' => 'active',
            'started_at' => now(),
            'expires_at' => $expiresAt,
            'auto_renew' => true,
        ]);

        return response()->json($subscription, 201);
    }

    public function show(Subscription $subscription) {
        $subscription->load(['user', 'profile', 'package']);
        return response()->json($subscription);
    }

    public function cancel(Subscription $subscription) {
        $subscription->update([
            'status' => 'cancelled',
            'cancelled_at' => now(),
            'auto_renew' => false,
        ]);

        return response()->json($subscription);
    }

    public function renew(Subscription $subscription) {
        if ($subscription->status !== 'active') {
            return response()->json(['message' => 'Seuls les abonnements actifs peuvent être renouvelés'], 400);
        }

        $expiresAt = match($subscription->billing_cycle) {
            'monthly' => $subscription->expires_at->addMonth(),
            'quarterly' => $subscription->expires_at->addMonths(3),
            'yearly' => $subscription->expires_at->addYear(),
        };

        $subscription->update(['expires_at' => $expiresAt]);

        return response()->json($subscription);
    }
}
