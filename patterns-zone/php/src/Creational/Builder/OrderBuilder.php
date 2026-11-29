<?php

declare(strict_types=1);

namespace PatternsZone\Creational\Builder;

use PatternsZone\Creational\Factory\Products\Product;

/**
 * Builder Pattern - Order Builder.
 *
 * Step-by-step construction of a complex order object with many options.
 * Allows creating orders with different parameter combinations.
 */
class OrderBuilder
{
    private Order $order;

    public function __construct()
    {
        $this->order = new Order();
    }

    public function setCustomer(string $name, string $email, string $phone): self
    {
        $this->order->setCustomer($name, $email, $phone);

        return $this;
    }

    public function addProduct(Product $product, int $quantity = 1): self
    {
        $this->order->addProduct($product, $quantity);

        return $this;
    }

    public function setShippingAddress(string $address, string $city, string $postalCode, string $country): self
    {
        $this->order->setShippingAddress($address, $city, $postalCode, $country);

        return $this;
    }

    public function setBillingAddress(string $address, string $city, string $postalCode, string $country): self
    {
        $this->order->setBillingAddress($address, $city, $postalCode, $country);

        return $this;
    }

    public function setPaymentMethod(string $method, array $details = []): self
    {
        $this->order->setPaymentMethod($method, $details);

        return $this;
    }

    public function setShippingMethod(string $method, float $cost = 0): self
    {
        $this->order->setShippingMethod($method, $cost);

        return $this;
    }

    public function addDiscount(string $code, float $amount): self
    {
        $this->order->addDiscount($code, $amount);

        return $this;
    }

    public function setNotes(string $notes): self
    {
        $this->order->setNotes($notes);

        return $this;
    }

    public function build(): Order
    {
        $this->order->calculateTotal();

        return $this->order;
    }
}
