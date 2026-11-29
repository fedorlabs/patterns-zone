<?php

declare(strict_types=1);

namespace PatternsZone\Creational\Builder;

use PatternsZone\Creational\Factory\Products\Product;

/**
 * Order Class - Complex object built by OrderBuilder.
 */
class Order
{
    private string $id;

    /** @var array{name?: string, email?: string, phone?: string} */
    private array $customer = [];

    /** @var array<array{product: Product, quantity: int, price: float}> */
    private array $products = [];

    /** @var array{address?: string, city?: string, postal_code?: string, country?: string} */
    private array $shippingAddress = [];

    /** @var array<string, mixed> */
    private array $billingAddress = [];

    /** @var array<string, mixed> */
    private array $paymentMethod = [];

    /** @var array<string, mixed> */
    private array $shippingMethod = [];

    /** @var array<array{code: string, amount: float}> */
    private array $discounts = [];

    private string $notes = '';

    private float $subtotal = 0;

    private float $shippingCost = 0;

    private float $discountAmount = 0;

    private float $total = 0;

    private \DateTime $createdAt;

    public function __construct()
    {
        $this->id = uniqid('order_', true);
        $this->createdAt = new \DateTime();
    }

    public function getId(): string
    {
        return $this->id;
    }

    public function setCustomer(string $name, string $email, string $phone): void
    {
        $this->customer = [
            'name' => $name,
            'email' => $email,
            'phone' => $phone,
        ];
    }

    public function addProduct(Product $product, int $quantity): void
    {
        $this->products[] = [
            'product' => $product,
            'quantity' => $quantity,
            'price' => $product->getPrice(),
        ];
    }

    public function setShippingAddress(string $address, string $city, string $postalCode, string $country): void
    {
        $this->shippingAddress = [
            'address' => $address,
            'city' => $city,
            'postal_code' => $postalCode,
            'country' => $country,
        ];
    }

    public function setBillingAddress(string $address, string $city, string $postalCode, string $country): void
    {
        $this->billingAddress = [
            'address' => $address,
            'city' => $city,
            'postal_code' => $postalCode,
            'country' => $country,
        ];
    }

    public function setPaymentMethod(string $method, array $details): void
    {
        $this->paymentMethod = [
            'method' => $method,
            'details' => $details,
        ];
    }

    public function setShippingMethod(string $method, float $cost): void
    {
        $this->shippingMethod = [
            'method' => $method,
            'cost' => $cost,
        ];
        $this->shippingCost = $cost;
    }

    public function addDiscount(string $code, float $amount): void
    {
        $this->discounts[] = [
            'code' => $code,
            'amount' => $amount,
        ];
    }

    public function setNotes(string $notes): void
    {
        $this->notes = $notes;
    }

    public function calculateTotal(): void
    {
        $this->subtotal = 0;
        foreach ($this->products as $item) {
            $this->subtotal += $item['price'] * $item['quantity'];
        }

        $this->discountAmount = 0;
        foreach ($this->discounts as $discount) {
            $this->discountAmount += $discount['amount'];
        }

        $this->total = $this->subtotal + $this->shippingCost - $this->discountAmount;
    }

    public function getTotal(): float
    {
        return $this->total;
    }

    public function getSubtotal(): float
    {
        return $this->subtotal;
    }

    public function getShippingCost(): float
    {
        return $this->shippingCost;
    }

    public function getDiscountAmount(): float
    {
        return $this->discountAmount;
    }

    public function getProducts(): array
    {
        return $this->products;
    }

    /**
     * @return array{name?: string, email?: string, phone?: string}
     */
    public function getCustomer(): array
    {
        return $this->customer;
    }

    public function getCreatedAt(): \DateTime
    {
        return $this->createdAt;
    }
}
