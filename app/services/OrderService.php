<?php

namespace App\services;
class OrderService
{
    public static function calculateTotal(Package $package, array $addOns = []): float
    {
        $total = $package->price;

        foreach ($addOns as $addOn) {
            $total += self::getAddOnPrice($addOn);
        }

        return $total;
    }

    private static function getAddOnPrice(string $addOn): float
    {
        $prices = [
            'extra_visual' => 10000,
            'extra_video_30s' => 60000,
            'extra_video_long' => 180000,
            'photo_session' => 50000,
            'ad_setup' => 40000,
            'landing_page' => 50000,
            'audit' => 50000,
        ];

        return $prices[$addOn] ?? 0;
    }

    public static function processPayment(Order $order, array $paymentDetails)
    {
        // Logique de traitement de paiement
        // Intégration avec CinetPay, PayPal, Stripe, etc.

        try {
            // Simuler le paiement
            $order->update([
                'payment_status' => 'paid',
                'payment_method' => $paymentDetails['method'],
                'payment_details' => $paymentDetails,
                'status' => 'in_progress',
                'started_at' => now(),
            ]);

            // Notifier le client et l'équipe
            $order->user->notify(new OrderPaymentConfirmedNotification($order));

            return ['success' => true, 'order' => $order];

        } catch (\Exception $e) {
            Log::error("Payment failed for order {$order->id}: " . $e->getMessage());
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }
}
