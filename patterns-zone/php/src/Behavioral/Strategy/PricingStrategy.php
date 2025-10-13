<?php

namespace PatternsZone\Behavioral\Strategy;

/**
 * Strategy Pattern - Pricing Strategy
 * 
 * Позволяет выбирать алгоритм расчета цены во время выполнения программы.
 * Полезно для различных стратегий ценообразования в интернет-магазине.
 */

// Интерфейс стратегии ценообразования
interface PricingStrategy
{
    public function calculatePrice(float $basePrice, array $context = []): float;
    public function getStrategyName(): string;
}

// Стратегия обычного ценообразования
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

// Стратегия скидки для постоянных клиентов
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

// Стратегия оптовых скидок
class BulkDiscountStrategy implements PricingStrategy
{
    private array $tiers;

    public function __construct()
    {
        $this->tiers = [
            10 => 5,   // 5% скидка при покупке от 10 штук
            50 => 10,  // 10% скидка при покупке от 50 штук
            100 => 15  // 15% скидка при покупке от 100 штук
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

// Стратегия сезонных скидок
class SeasonalPricingStrategy implements PricingStrategy
{
    private array $seasonalMultipliers;

    public function __construct()
    {
        $this->seasonalMultipliers = [
            'spring' => 1.0,
            'summer' => 1.1,  // +10% летом
            'autumn' => 0.9,  // -10% осенью
            'winter' => 1.2   // +20% зимой
        ];
    }

    public function calculatePrice(float $basePrice, array $context = []): float
    {
        $season = $context['season'] ?? $this->getCurrentSeason();
        $multiplier = $this->seasonalMultipliers[$season] ?? 1.0;
        
        return $basePrice * $multiplier;
    }

    public function getStrategyName(): string
    {
        return 'Seasonal Pricing';
    }

    private function getCurrentSeason(): string
    {
        $month = (int)date('n');
        return match (true) {
            $month >= 3 && $month <= 5 => 'spring',
            $month >= 6 && $month <= 8 => 'summer',
            $month >= 9 && $month <= 11 => 'autumn',
            default => 'winter'
        };
    }
}

// Стратегия динамического ценообразования
class DynamicPricingStrategy implements PricingStrategy
{
    public function calculatePrice(float $basePrice, array $context = []): float
    {
        $demand = $context['demand'] ?? 0.5; // 0.0 - низкий спрос, 1.0 - высокий спрос
        $competitorPrice = $context['competitor_price'] ?? $basePrice;
        $inventory = $context['inventory'] ?? 100;
        
        // Увеличиваем цену при высоком спросе
        $demandMultiplier = 1 + ($demand - 0.5) * 0.4; // ±20% в зависимости от спроса
        
        // Учитываем цену конкурентов
        $competitorMultiplier = $competitorPrice / $basePrice;
        
        // Увеличиваем цену при низких остатках
        $inventoryMultiplier = $inventory < 10 ? 1.1 : 1.0;
        
        return $basePrice * $demandMultiplier * $competitorMultiplier * $inventoryMultiplier;
    }

    public function getStrategyName(): string
    {
        return 'Dynamic Pricing';
    }
}

// Стратегия для VIP клиентов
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

// Контекст - класс, который использует стратегию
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

// Фабрика для создания стратегий
class PricingStrategyFactory
{
    public static function createStrategy(string $type, array $params = []): PricingStrategy
    {
        return match ($type) {
            'regular' => new RegularPricingStrategy(),
            'loyalty' => new LoyaltyDiscountStrategy($params['discount'] ?? 10.0),
            'bulk' => new BulkDiscountStrategy(),
            'seasonal' => new SeasonalPricingStrategy(),
            'dynamic' => new DynamicPricingStrategy(),
            'vip' => new VIPPricingStrategy($params['discount'] ?? 20.0),
            default => throw new \InvalidArgumentException("Unknown pricing strategy: {$type}")
        };
    }

    public static function getAvailableStrategies(): array
    {
        return ['regular', 'loyalty', 'bulk', 'seasonal', 'dynamic', 'vip'];
    }
}

// Демонстрационный класс для тестирования стратегий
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
                'inventory' => 5
            ],
            'vip' => ['discount' => 25.0]
        ];

        foreach ($strategies as $strategyType => $params) {
            $strategy = PricingStrategyFactory::createStrategy($strategyType, $params);
            $this->context->setStrategy($strategy);
            
            $finalPrice = $this->context->calculatePrice($basePrice, $params);
            $savings = $basePrice - $finalPrice;
            
            echo sprintf(
                "%-20s: %.2f€ (экономия: %.2f€)\n",
                $strategy->getStrategyName(),
                $finalPrice,
                $savings
            );
        }
    }
}



