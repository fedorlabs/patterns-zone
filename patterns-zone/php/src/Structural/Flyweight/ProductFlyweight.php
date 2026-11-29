<?php

declare(strict_types=1);

namespace PatternsZone\Structural\Flyweight;

/**
 * Flyweight Pattern - Product Flyweight.
 *
 * Saves memory by sharing common data between many objects.
 * Useful for products with identical attributes.
 */

// Intrinsic state (shared)
class ProductIntrinsicState
{
    private string $category;

    private string $brand;

    private string $material;

    private array $specifications;

    public function __construct(string $category, string $brand, string $material, array $specifications = [])
    {
        $this->category = $category;
        $this->brand = $brand;
        $this->material = $material;
        $this->specifications = $specifications;
    }

    public function getCategory(): string
    {
        return $this->category;
    }

    public function getBrand(): string
    {
        return $this->brand;
    }

    public function getMaterial(): string
    {
        return $this->material;
    }

    public function getSpecifications(): array
    {
        return $this->specifications;
    }

    public function getKey(): string
    {
        return md5($this->category . $this->brand . $this->material . serialize($this->specifications));
    }
}

// Extrinsic state (unique per object)
class ProductExtrinsicState
{
    private string $name;

    private float $price;

    private string $sku;

    private int $stock;

    private string $color;

    private string $size;

    public function __construct(string $name, float $price, string $sku, int $stock, string $color, string $size)
    {
        $this->name = $name;
        $this->price = $price;
        $this->sku = $sku;
        $this->stock = $stock;
        $this->color = $color;
        $this->size = $size;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getPrice(): float
    {
        return $this->price;
    }

    public function getSku(): string
    {
        return $this->sku;
    }

    public function getStock(): int
    {
        return $this->stock;
    }

    public function getColor(): string
    {
        return $this->color;
    }

    public function getSize(): string
    {
        return $this->size;
    }

    public function setStock(int $stock): void
    {
        $this->stock = $stock;
    }
}

// Flyweight object
class ProductFlyweight
{
    private ProductIntrinsicState $intrinsicState;

    public function __construct(ProductIntrinsicState $intrinsicState)
    {
        $this->intrinsicState = $intrinsicState;
    }

    public function render(ProductExtrinsicState $extrinsicState): string
    {
        return \sprintf(
            'Product: %s | Price: %.2f€ | Brand: %s | Category: %s | Color: %s | Size: %s | Material: %s | SKU: %s | Stock: %d',
            $extrinsicState->getName(),
            $extrinsicState->getPrice(),
            $this->intrinsicState->getBrand(),
            $this->intrinsicState->getCategory(),
            $extrinsicState->getColor(),
            $extrinsicState->getSize(),
            $this->intrinsicState->getMaterial(),
            $extrinsicState->getSku(),
            $extrinsicState->getStock(),
        );
    }

    public function getIntrinsicState(): ProductIntrinsicState
    {
        return $this->intrinsicState;
    }
}

// Flyweight factory
class ProductFlyweightFactory
{
    /** @var array<string, ProductFlyweight> */
    private array $flyweights = [];

    public function getFlyweight(string $category, string $brand, string $material, array $specifications = []): ProductFlyweight
    {
        $intrinsicState = new ProductIntrinsicState($category, $brand, $material, $specifications);
        $key = $intrinsicState->getKey();

        if (!isset($this->flyweights[$key])) {
            $this->flyweights[$key] = new ProductFlyweight($intrinsicState);
        }

        return $this->flyweights[$key];
    }

    public function getFlyweightCount(): int
    {
        return \count($this->flyweights);
    }

    public function getFlyweightKeys(): array
    {
        return array_keys($this->flyweights);
    }
}

// Context - uses Flyweight
class ProductContext
{
    private ProductFlyweight $flyweight;

    private ProductExtrinsicState $extrinsicState;

    public function __construct(ProductFlyweight $flyweight, ProductExtrinsicState $extrinsicState)
    {
        $this->flyweight = $flyweight;
        $this->extrinsicState = $extrinsicState;
    }

    public function render(): string
    {
        return $this->flyweight->render($this->extrinsicState);
    }

    public function getFlyweight(): ProductFlyweight
    {
        return $this->flyweight;
    }

    public function getExtrinsicState(): ProductExtrinsicState
    {
        return $this->extrinsicState;
    }
}

// Demo class for creating many products
class ProductCatalog
{
    private ProductFlyweightFactory $factory;

    /** @var array<ProductContext> */
    private array $products = [];

    public function __construct()
    {
        $this->factory = new ProductFlyweightFactory();
    }

    public function addProduct(
        string $name,
        float $price,
        string $sku,
        int $stock,
        string $color,
        string $size,
        string $category,
        string $brand,
        string $material,
        array $specifications = [],
    ): void {
        $flyweight = $this->factory->getFlyweight($category, $brand, $material, $specifications);
        $extrinsicState = new ProductExtrinsicState($name, $price, $sku, $stock, $color, $size);

        $this->products[] = new ProductContext($flyweight, $extrinsicState);
    }

    /**
     * @return array<ProductContext>
     */
    public function getAllProducts(): array
    {
        return $this->products;
    }

    public function getFlyweightCount(): int
    {
        return $this->factory->getFlyweightCount();
    }

    public function renderAllProducts(): string
    {
        $output = "=== PRODUCT CATALOG ===\n";
        $output .= 'Flyweight objects used: ' . $this->getFlyweightCount() . "\n";
        $output .= 'Total products: ' . \count($this->products) . "\n\n";

        foreach ($this->products as $product) {
            $output .= $product->render() . "\n";
        }

        return $output;
    }
}
