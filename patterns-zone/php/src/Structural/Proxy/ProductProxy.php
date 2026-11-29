<?php

declare(strict_types=1);

namespace PatternsZone\Structural\Proxy;

use PatternsZone\Creational\Factory\Products\Product;

/**
 * Proxy Pattern - Product Proxy.
 *
 * Controls access to product objects by adding extra logic
 * (lazy loading, caching, access control, logging).
 */

// Product interface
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

// Real product object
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
            // Simulated database loading
            $this->product = $this->loadFromDatabase($this->sku);
            $this->loaded = true;
            echo "Loaded product with SKU: {$this->sku}\n";
        }
    }

    private function loadFromDatabase(string $sku): Product
    {
        // Simulated database loading
        // A real application would query the database here
        $products = [
            'BOOK001' => [
                'type' => 'book',
                'data' => [
                    'name' => 'PHP Design Patterns',
                    'price' => 29.99,
                    'description' => 'Complete guide to design patterns',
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
                    'description' => 'Professional laptop',
                    'brand' => 'Apple',
                    'model' => 'M2 Pro',
                    'warranty' => 24,
                ],
            ],
            'CLOTH001' => [
                'type' => 'clothing',
                'data' => [
                    'name' => 'T-Shirt',
                    'price' => 19.99,
                    'description' => 'Comfortable cotton T-shirt',
                    'size' => 'M',
                    'color' => 'Black',
                    'material' => '100% cotton',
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

// Caching proxy
class CachedProductProxy implements ProductInterface
{
    private RealProduct $realProduct;

    /** @var array<string, array{value: mixed, timestamp: int}> */
    private array $cache = [];

    private int $cacheExpiry = 300; // 5 minutes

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

    /**
     * @template T
     *
     * @param callable(): T $loader
     *
     * @return T
     */
    private function getCachedValue(string $key, callable $loader): mixed
    {
        if (!isset($this->cache[$key]) || $this->isCacheExpired($key)) {
            $this->cache[$key] = [
                'value' => $loader(),
                'timestamp' => time(),
            ];
        }

        /** @var T */
        return $this->cache[$key]['value'];
    }

    private function isCacheExpired(string $key): bool
    {
        return (time() - $this->cache[$key]['timestamp']) > $this->cacheExpiry;
    }
}

// Access control proxy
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

// Logging proxy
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
