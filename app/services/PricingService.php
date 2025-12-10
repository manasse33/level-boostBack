<?php

namespace App\services;
class PricingService
{
    public static function getPackageByBudget(float $budget, string $type = null)
    {
        $query = Package::where('active', true)
            ->where('price', '<=', $budget);

        if ($type) {
            $query->where('type', $type);
        }

        return $query->orderBy('price', 'desc')->first();
    }

    public static function applyDiscount(float $amount, string $discountType, float $discountValue): float
    {
        if ($discountType === 'percentage') {
            return $amount * (1 - ($discountValue / 100));
        }

        if ($discountType === 'fixed') {
            return max(0, $amount - $discountValue);
        }

        return $amount;
    }

    public static function calculateSubscriptionDiscount(string $billingCycle): float
    {
        return match($billingCycle) {
            'monthly' => 0,
            'quarterly' => 10, // 10% discount
            'yearly' => 20,    // 20% discount
            default => 0,
        };
    }
}

