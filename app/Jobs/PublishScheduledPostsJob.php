<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
class PublishScheduledPostsJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function handle()
    {
        $posts = Post::where('status', 'scheduled')
            ->where('scheduled_at', '<=', now())
            ->get();

        foreach ($posts as $post) {
            $post->update([
                'status' => 'published',
                'published_at' => now(),
            ]);

            // Notifier le propriétaire
            $post->profile->user->notify(new PostPublishedNotification($post));
        }

        Log::info("Published {$posts->count()} scheduled posts");
    }
}

// RenewSubscriptionsJob.php
class RenewSubscriptionsJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function handle()
    {
        $subscriptions = Subscription::where('status', 'active')
            ->where('auto_renew', true)
            ->where('expires_at', '<=', now()->addDay())
            ->get();

        foreach ($subscriptions as $subscription) {
            try {
                // Logique de paiement (Stripe, PayPal, etc.)
                // $payment = PaymentService::charge($subscription->user, $subscription->price);

                $expiresAt = match($subscription->billing_cycle) {
                    'monthly' => $subscription->expires_at->addMonth(),
                    'quarterly' => $subscription->expires_at->addMonths(3),
                    'yearly' => $subscription->expires_at->addYear(),
                };

                $subscription->update(['expires_at' => $expiresAt]);

                $subscription->user->notify(new SubscriptionRenewedNotification($subscription));

            } catch (\Exception $e) {
                Log::error("Subscription renewal failed: " . $e->getMessage());
                $subscription->user->notify(new SubscriptionRenewalFailedNotification($subscription));
            }
        }
    }
}