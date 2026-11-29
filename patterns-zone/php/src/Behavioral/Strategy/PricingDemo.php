<?php

declare(strict_types=1);

namespace PatternsZone\Behavioral\Strategy;

class PricingDemo
{
    private PricingContext $context;

    public function __construct()
    {
        $this->context = new PricingContext(new RegularPricingStrategy());
    }

    public function demonstratePricing(float $basePrice = 100.0): void
    {
        echo "=== ДЕМОНСТРАЦИЯ СТРАТЕГИЙ ЦЕНООБРАЗОВАНИЯ ===\n";
        echo "Базовая цена: {$basePrice}€\n\n";

        $strategies = [
            'regular' => [],
            'loyalty' => ['discount' => 15.0],
            'bulk' => ['quantity' => 25],
            'seasonal' => ['season' => 'winter'],
            'dynamic' => [
                'demand' => 0.8,
                'competitor_price' => 95.0,
                'inventory' => 5,
            ],
            'vip' => ['discount' => 25.0],
        ];

        foreach ($strategies as $strategyType => $params) {
            $strategy = PricingStrategyFactory::createStrategy($strategyType, $params);
            $this->context->setStrategy($strategy);

            $finalPrice = $this->context->calculatePrice($basePrice, $params);
            $savings = $basePrice - $finalPrice;

            echo \sprintf(
                "%-20s: %.2f€ (экономия: %.2f€)\n",
                $strategy->getStrategyName(),
                $finalPrice,
                $savings,
            );
        }
    }
}
