<?php

namespace PatternsZone\Behavioral\Strategy;

/**
 * Context для Strategy Pattern
 */
class PricingContext
{
    private PricingStrategy $strategy;

    public function __construct(PricingStrategy $strategy)
    {
        $this->strategy = $strategy;
    }

    public function setStrategy(PricingStrategy $strategy): void
    {
        $this->strategy = $strategy;
    }

    public function calculatePrice(float $basePrice): float
    {
        return $this->strategy->calculatePrice($basePrice);
    }
}
