<?php

declare(strict_types=1);

namespace PatternsZone\Behavioral\Strategy;

/**
 * Strategy Pattern - Pricing Strategy.
 *
 * Allows choosing a price calculation algorithm at runtime.
 * Useful for various pricing strategies in an online store.
 */

// Pricing strategy interface
interface PricingStrategy
{
    public function calculatePrice(float $basePrice, array $context = []): float;

    public function getStrategyName(): string;
}

// Regular pricing strategy
class RegularPricingStrategy implements PricingStrategy
{
    public function calculatePrice(float $basePrice, array $context = []): float
    {
        return $basePrice;
    }

    public function getStrategyName(): string
    {
        return 'Regular Pricing';
    }
}

// Loyalty discount strategy
class LoyaltyDiscountStrategy implements PricingStrategy
{
    private float $discountPercent;

    public function __construct(float $discountPercent = 10.0)
    {
        $this->discountPercent = $discountPercent;
    }

    public function calculatePrice(float $basePrice, array $context = []): float
    {
        $discount = $basePrice * ($this->discountPercent / 100);

        return $basePrice - $discount;
    }

    public function getStrategyName(): string
    {
        return "Loyalty Discount ({$this->discountPercent}%)";
    }
}

// Bulk discount strategy
class BulkDiscountStrategy implements PricingStrategy
{
    /** @var array<int, float> */
    private array $tiers;

    public function __construct()
    {
        $this->tiers = [
            10 => 5,   // 5% discount when buying 10+ items
            50 => 10,  // 10% discount when buying 50+ items
            100 => 15,  // 15% discount when buying 100+ items
        ];
    }

    public function calculatePrice(float $basePrice, array $context = []): float
    {
        $quantity = $context['quantity'] ?? 1;

        $discountPercent = 0;
        foreach ($this->tiers as $minQuantity => $discount) {
            if ($quantity >= $minQuantity) {
                $discountPercent = $discount;
            }
        }

        $discount = $basePrice * ($discountPercent / 100);

        return $basePrice - $discount;
    }

    public function getStrategyName(): string
    {
        return 'Bulk Discount';
    }
}

// Seasonal discount strategy
class SeasonalPricingStrategy implements PricingStrategy
{
    /** @var array<string, float> */
    private array $seasonalMultipliers;

    public function __construct()
    {
        $this->seasonalMultipliers = [
            'spring' => 1.0,
            'summer' => 1.1,  // +10% in summer
            'autumn' => 0.9,  // -10% in autumn
            'winter' => 1.2,   // +20% in winter
        ];
    }

    public function calculatePrice(float $basePrice, array $context = []): float
    {
        $season = $context['season'] ?? null;

        if (!\is_string($season)) {
            $season = $this->getCurrentSeason();
        }

        $multiplier = $this->seasonalMultipliers[$season] ?? 1.0;

        return $basePrice * $multiplier;
    }

    public function getStrategyName(): string
    {
        return 'Seasonal Pricing';
    }

    private function getCurrentSeason(): string
    {
        $month = (int) date('n');

        return match (true) {
            $month >= 3 && $month <= 5 => 'spring',
            $month >= 6 && $month <= 8 => 'summer',
            $month >= 9 && $month <= 11 => 'autumn',
            default => 'winter'
        };
    }
}

// Dynamic pricing strategy
class DynamicPricingStrategy implements PricingStrategy
{
    public function calculatePrice(float $basePrice, array $context = []): float
    {
        $demandRaw = $context['demand'] ?? null; // 0.0 - low demand, 1.0 - high demand
        $demand = is_numeric($demandRaw) ? (float) $demandRaw : 0.5;
        $competitorPriceRaw = $context['competitor_price'] ?? null;
        $competitorPrice = is_numeric($competitorPriceRaw) ? (float) $competitorPriceRaw : $basePrice;
        $inventory = $context['inventory'] ?? 100;

        // Raise the price when demand is high
        $demandMultiplier = 1 + ($demand - 0.5) * 0.4; // ±20% depending on demand

        // Factor in competitor pricing
        $competitorMultiplier = $competitorPrice / $basePrice;

        // Raise the price when stock is low
        $inventoryMultiplier = $inventory < 10 ? 1.1 : 1.0;

        return $basePrice * $demandMultiplier * $competitorMultiplier * $inventoryMultiplier;
    }

    public function getStrategyName(): string
    {
        return 'Dynamic Pricing';
    }
}

// VIP customer strategy
class VIPPricingStrategy implements PricingStrategy
{
    private float $discountPercent;

    public function __construct(float $discountPercent = 20.0)
    {
        $this->discountPercent = $discountPercent;
    }

    public function calculatePrice(float $basePrice, array $context = []): float
    {
        $discount = $basePrice * ($this->discountPercent / 100);

        return $basePrice - $discount;
    }

    public function getStrategyName(): string
    {
        return "VIP Pricing ({$this->discountPercent}% discount)";
    }
}

// Context - the class that uses the strategy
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

    public function calculatePrice(float $basePrice, array $context = []): float
    {
        return $this->strategy->calculatePrice($basePrice, $context);
    }

    public function getCurrentStrategy(): string
    {
        return $this->strategy->getStrategyName();
    }
}

// Factory for creating strategies
class PricingStrategyFactory
{
    /**
     * @param array<string, mixed> $params
     */
    public static function createStrategy(string $type, array $params = []): PricingStrategy
    {
        return match ($type) {
            'regular' => new RegularPricingStrategy(),
            'loyalty' => new LoyaltyDiscountStrategy(self::floatParam($params, 'discount', 10.0)),
            'bulk' => new BulkDiscountStrategy(),
            'seasonal' => new SeasonalPricingStrategy(),
            'dynamic' => new DynamicPricingStrategy(),
            'vip' => new VIPPricingStrategy(self::floatParam($params, 'discount', 20.0)),
            default => throw new \InvalidArgumentException("Unknown pricing strategy: {$type}")
        };
    }

    /**
     * @return array<string>
     */
    public static function getAvailableStrategies(): array
    {
        return ['regular', 'loyalty', 'bulk', 'seasonal', 'dynamic', 'vip'];
    }

    /**
     * @param array<string, mixed> $params
     */
    private static function floatParam(array $params, string $key, float $default): float
    {
        $value = $params[$key] ?? null;

        return is_numeric($value) ? (float) $value : $default;
    }
}

// Demo class for testing strategies
