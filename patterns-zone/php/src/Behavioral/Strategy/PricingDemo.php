<?php

namespace PatternsZone\Behavioral\Strategy;

use PatternsZone\Behavioral\Strategy\PricingStrategy\PricingDemo as BasePricingDemo;

/**
 * Демонстрационный класс для Strategy Pattern
 */
class PricingDemo
{
    public function demonstratePricing(float $basePrice = 100.0): void
    {
        $demo = new BasePricingDemo();
        $demo->demonstratePricing($basePrice);
    }
}
