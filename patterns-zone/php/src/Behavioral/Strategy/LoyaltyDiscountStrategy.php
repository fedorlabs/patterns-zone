<?php

namespace PatternsZone\Behavioral\Strategy;

/**
 * Стратегия лояльности для Strategy Pattern
 */
class LoyaltyDiscountStrategy implements PricingStrategy
{
    private float $discountPercent;

    public function __construct(float $discountPercent)
    {
        $this->discountPercent = $discountPercent;
    }

    public function calculatePrice(float $basePrice): float
    {
        $discount = $basePrice * ($this->discountPercent / 100);

        return $basePrice - $discount;
    }
}
