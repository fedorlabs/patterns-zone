<?php

declare(strict_types=1);

namespace PatternsZone\Structural\Proxy;

use PatternsZone\Creational\Factory\Products\Product;

/**
 * Proxy Pattern - Product Proxy.
 *
 * Контролирует доступ к объектам продуктов, добавляя дополнительную логику
 * (ленивая загрузка, кэширование, контроль доступа, логирование).
 */

// Интерфейс для продукта
interface ProductInterface
{
    public function getName(): string;

    public function getPrice(): float;

    public function getDescription(): string;

    public function getSku(): string;

    public function getStock(): int;

    public function isInStock(): bool;

    public function getType(): string;

    public function getDetails(): array;
}

// Реальный объект продукта
class RealProduct implements ProductInterface
{
    private string $sku;

    private Product $product;

    private bool $loaded = false;

    public function __construct(string $sku)
    {
        $this->sku = $sku;
    }

    public function getName(): string
    {
        $this->loadProduct();

        return $this->product->getName();
    }

    public function getPrice(): float
    {
        $this->loadProduct();

        return $this->product->getPrice();
    }

    public function getDescription(): string
    {
        $this->loadProduct();

        return $this->product->getDescription();
    }

    public function getSku(): string
    {
        return $this->sku;
    }

    public function getStock(): int
    {
        $this->loadProduct();

        return $this->product->getStock();
    }

    public function isInStock(): bool
    {
        $this->loadProduct();

        return $this->product->isInStock();
    }

    public function getType(): string
    {
        $this->loadProduct();

        return $this->product->getType();
    }

    public function getDetails(): array
    {
        $this->loadProduct();

        return $this->product->getDetails();
    }

    private function loadProduct(): void
    {
        if (!$this->loaded) {
            // Симуляция загрузки из базы данных
            $this->product = $this->loadFromDatabase($this->sku);
            $this->loaded = true;
            echo "Загружен продукт с SKU: {$this->sku}\n";
        }
    }

    private function loadFromDatabase(string $sku): Product
    {
        // Симуляция загрузки из базы данных
        // В реальном приложении здесь был бы запрос к БД
        $products = [
            'BOOK001' => [
                'type' => 'book',
                'data' => [
                    'name' => 'PHP Design Patterns',
                    'price' => 29.99,
                    'description' => 'Полное руководство по паттернам проектирования',
                    'author' => 'John Doe',
                    'isbn' => '978-1234567890',
                    'pages' => 350,
                ],
            ],
            'ELEC001' => [
                'type' => 'electronics',
                'data' => [
                    'name' => 'MacBook Pro',
                    'price' => 1999.99,
                    'description' => 'Профессиональный ноутбук',
                    'brand' => 'Apple',
                    'model' => 'M2 Pro',
                    'warranty' => 24,
                ],
            ],
            'CLOTH001' => [
                'type' => 'clothing',
                'data' => [
                    'name' => 'Футболка',
                    'price' => 19.99,
                    'description' => 'Удобная хлопковая футболка',
                    'size' => 'M',
                    'color' => 'Черная',
                    'material' => '100% хлопок',
                ],
            ],
        ];

        if (!isset($products[$sku])) {
            throw new \Exception("Product with SKU {$sku} not found");
        }

        $productData = $products[$sku];

        return \PatternsZone\Creational\Factory\ProductFactory::createProduct(
            $productData['type'],
            $productData['data'],
        );
    }
}

// Proxy с кэшированием
class CachedProductProxy implements ProductInterface
{
    private RealProduct $realProduct;

    private array $cache = [];

    private int $cacheExpiry = 300; // 5 минут

    public function __construct(string $sku)
    {
        $this->realProduct = new RealProduct($sku);
    }

    public function getName(): string
    {
        return $this->getCachedValue('name', fn () => $this->realProduct->getName());
    }

    public function getPrice(): float
    {
        return $this->getCachedValue('price', fn () => $this->realProduct->getPrice());
    }

    public function getDescription(): string
    {
        return $this->getCachedValue('description', fn () => $this->realProduct->getDescription());
    }

    public function getSku(): string
    {
        return $this->realProduct->getSku();
    }

    public function getStock(): int
    {
        return $this->getCachedValue('stock', fn () => $this->realProduct->getStock());
    }

    public function isInStock(): bool
    {
        return $this->getCachedValue('in_stock', fn () => $this->realProduct->isInStock());
    }

    public function getType(): string
    {
        return $this->getCachedValue('type', fn () => $this->realProduct->getType());
    }

    public function getDetails(): array
    {
        return $this->getCachedValue('details', fn () => $this->realProduct->getDetails());
    }

    public function clearCache(): void
    {
        $this->cache = [];
    }

    private function getCachedValue(string $key, callable $loader): mixed
    {
        if (!isset($this->cache[$key]) || $this->isCacheExpired($key)) {
            $this->cache[$key] = [
                'value' => $loader(),
                'timestamp' => time(),
            ];
        }

        return $this->cache[$key]['value'];
    }

    private function isCacheExpired(string $key): bool
    {
        return (time() - $this->cache[$key]['timestamp']) > $this->cacheExpiry;
    }
}

// Proxy с контролем доступа
class AccessControlProductProxy implements ProductInterface
{
    private RealProduct $realProduct;

    private array $userPermissions;

    public function __construct(string $sku, array $userPermissions = [])
    {
        $this->realProduct = new RealProduct($sku);
        $this->userPermissions = $userPermissions;
    }

    public function getName(): string
    {
        return $this->realProduct->getName();
    }

    public function getPrice(): float
    {
        if (!$this->hasPermission('view_price')) {
            throw new \Exception('Access denied: Cannot view product price');
        }

        return $this->realProduct->getPrice();
    }

    public function getDescription(): string
    {
        return $this->realProduct->getDescription();
    }

    public function getSku(): string
    {
        return $this->realProduct->getSku();
    }

    public function getStock(): int
    {
        if (!$this->hasPermission('view_stock')) {
            throw new \Exception('Access denied: Cannot view product stock');
        }

        return $this->realProduct->getStock();
    }

    public function isInStock(): bool
    {
        if (!$this->hasPermission('view_stock')) {
            throw new \Exception('Access denied: Cannot view product stock');
        }

        return $this->realProduct->isInStock();
    }

    public function getType(): string
    {
        return $this->realProduct->getType();
    }

    public function getDetails(): array
    {
        if (!$this->hasPermission('view_details')) {
            throw new \Exception('Access denied: Cannot view product details');
        }

        return $this->realProduct->getDetails();
    }

    private function hasPermission(string $permission): bool
    {
        return \in_array($permission, $this->userPermissions) || \in_array('admin', $this->userPermissions);
    }
}

// Proxy с логированием
class LoggingProductProxy implements ProductInterface
{
    private RealProduct $realProduct;

    private array $accessLog = [];

    public function __construct(string $sku)
    {
        $this->realProduct = new RealProduct($sku);
    }

    public function getName(): string
    {
        $this->logAccess('getName');

        return $this->realProduct->getName();
    }

    public function getPrice(): float
    {
        $this->logAccess('getPrice');

        return $this->realProduct->getPrice();
    }

    public function getDescription(): string
    {
        $this->logAccess('getDescription');

        return $this->realProduct->getDescription();
    }

    public function getSku(): string
    {
        return $this->realProduct->getSku();
    }

    public function getStock(): int
    {
        $this->logAccess('getStock');

        return $this->realProduct->getStock();
    }

    public function isInStock(): bool
    {
        $this->logAccess('isInStock');

        return $this->realProduct->isInStock();
    }

    public function getType(): string
    {
        $this->logAccess('getType');

        return $this->realProduct->getType();
    }

    public function getDetails(): array
    {
        $this->logAccess('getDetails');

        return $this->realProduct->getDetails();
    }

    public function getAccessLog(): array
    {
        return $this->accessLog;
    }

    public function clearAccessLog(): void
    {
        $this->accessLog = [];
    }

    private function logAccess(string $method): void
    {
        $this->accessLog[] = [
            'method' => $method,
            'timestamp' => date('Y-m-d H:i:s'),
            'sku' => $this->realProduct->getSku(),
        ];
    }
}
