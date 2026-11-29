<?php

declare(strict_types=1);

namespace PatternsZone\Structural\Decorator;

use PatternsZone\Creational\Factory\Products\Product;

/**
 * Decorator Pattern - Product Decorator.
 *
 * Позволяет динамически добавлять новую функциональность к продуктам
 * без изменения их базовой структуры.
 */

// Базовый декоратор
abstract class ProductDecorator extends Product
{
    protected Product $product;

    public function __construct(Product $product)
    {
        parent::__construct($product->getName(), $product->getPrice(), $product->getDescription(), $product->getSku());
        $this->product = $product;
    }

    public function getName(): string
    {
        return $this->product->getName();
    }

    public function getPrice(): float
    {
        return $this->product->getPrice();
    }

    public function getDescription(): string
    {
        return $this->product->getDescription();
    }

    public function getSku(): string
    {
        return $this->product->getSku();
    }

    public function getStock(): int
    {
        return $this->product->getStock();
    }

    public function setStock(int $stock): void
    {
        $this->product->setStock($stock);
    }

    public function isInStock(): bool
    {
        return $this->product->isInStock();
    }

    public function getType(): string
    {
        return $this->product->getType();
    }

    public function getDetails(): array
    {
        return $this->product->getDetails();
    }
}

// Декоратор для скидки
class DiscountDecorator extends ProductDecorator
{
    private float $discountPercent;

    public function __construct(Product $product, float $discountPercent)
    {
        parent::__construct($product);
        $this->discountPercent = $discountPercent;
    }

    public function getPrice(): float
    {
        $originalPrice = parent::getPrice();

        return round($originalPrice * (1 - $this->discountPercent / 100), 2);
    }

    public function getDescription(): string
    {
        return parent::getDescription() . " [Скидка {$this->discountPercent}%]";
    }

    public function getOriginalPrice(): float
    {
        return parent::getPrice();
    }

    public function getDiscountAmount(): float
    {
        return parent::getPrice() - $this->getPrice();
    }
}

// Декоратор для быстрой доставки
class FastShippingDecorator extends ProductDecorator
{
    private float $shippingCost;

    public function __construct(Product $product, float $shippingCost = 5.99)
    {
        parent::__construct($product);
        $this->shippingCost = $shippingCost;
    }

    public function getDescription(): string
    {
        return parent::getDescription() . " [Быстрая доставка: {$this->shippingCost}€]";
    }

    public function getShippingCost(): float
    {
        return $this->shippingCost;
    }

    public function getTotalPrice(): float
    {
        return round($this->getPrice() + $this->shippingCost, 2);
    }
}

// Декоратор для гарантии
class WarrantyDecorator extends ProductDecorator
{
    private int $warrantyMonths;

    public function __construct(Product $product, int $warrantyMonths = 12)
    {
        parent::__construct($product);
        $this->warrantyMonths = $warrantyMonths;
    }

    public function getDescription(): string
    {
        return parent::getDescription() . " [Гарантия {$this->warrantyMonths} месяцев]";
    }

    public function getWarrantyMonths(): int
    {
        return $this->warrantyMonths;
    }
}

// Декоратор для эксклюзивности
class ExclusiveDecorator extends ProductDecorator
{
    public function getDescription(): string
    {
        return parent::getDescription() . ' [ЭКСКЛЮЗИВНЫЙ ТОВАР]';
    }

    public function getPrice(): float
    {
        // Эксклюзивные товары стоят на 20% дороже
        return round(parent::getPrice() * 1.2, 2);
    }

    public function isExclusive(): bool
    {
        return true;
    }
}

// Декоратор для ограниченного тиража
class LimitedEditionDecorator extends ProductDecorator
{
    private int $totalQuantity;

    private int $remainingQuantity;

    public function __construct(Product $product, int $totalQuantity)
    {
        parent::__construct($product);
        $this->totalQuantity = $totalQuantity;
        $this->remainingQuantity = $totalQuantity;
    }

    public function getDescription(): string
    {
        return parent::getDescription() . " [Ограниченный тираж: {$this->remainingQuantity}/{$this->totalQuantity}]";
    }

    public function getTotalQuantity(): int
    {
        return $this->totalQuantity;
    }

    public function getRemainingQuantity(): int
    {
        return $this->remainingQuantity;
    }

    public function isLimitedEdition(): bool
    {
        return true;
    }

    public function reserveItem(): bool
    {
        if ($this->remainingQuantity > 0) {
            $this->remainingQuantity--;

            return true;
        }

        return false;
    }
}

// Фабрика для создания декорированных продуктов
class DecoratedProductFactory
{
    public static function createDiscountedProduct(Product $product, float $discountPercent): DiscountDecorator
    {
        return new DiscountDecorator($product, $discountPercent);
    }

    public static function createFastShippingProduct(Product $product, float $shippingCost = 5.99): FastShippingDecorator
    {
        return new FastShippingDecorator($product, $shippingCost);
    }

    public static function createWarrantyProduct(Product $product, int $warrantyMonths = 12): WarrantyDecorator
    {
        return new WarrantyDecorator($product, $warrantyMonths);
    }

    public static function createExclusiveProduct(Product $product): ExclusiveDecorator
    {
        return new ExclusiveDecorator($product);
    }

    public static function createLimitedEditionProduct(Product $product, int $totalQuantity): LimitedEditionDecorator
    {
        return new LimitedEditionDecorator($product, $totalQuantity);
    }
}
