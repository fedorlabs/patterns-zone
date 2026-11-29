<?php

declare(strict_types=1);

namespace PatternsZone\Behavioral\State;

/**
 * State Pattern - Order State.
 *
 * Lets an object change its behavior depending on its internal state.
 * Useful for managing the order lifecycle.
 */

// State interface
interface OrderState
{
    public function processOrder(Order $order): void;

    public function cancelOrder(Order $order): void;

    public function shipOrder(Order $order): void;

    public function deliverOrder(Order $order): void;

    public function getStateName(): string;
}

// Concrete states
class PendingState implements OrderState
{
    public function processOrder(Order $order): void
    {
        echo "Processing order {$order->getId()} - moving to confirmed state\n";
        $order->setState(new ConfirmedState());
    }

    public function cancelOrder(Order $order): void
    {
        echo "Cancelling order {$order->getId()} - moving to cancelled state\n";
        $order->setState(new CancelledState());
    }

    public function shipOrder(Order $order): void
    {
        echo "Cannot ship order {$order->getId()} - order is still pending\n";
    }

    public function deliverOrder(Order $order): void
    {
        echo "Cannot deliver order {$order->getId()} - order is still pending\n";
    }

    public function getStateName(): string
    {
        return 'Pending';
    }
}

class ConfirmedState implements OrderState
{
    public function processOrder(Order $order): void
    {
        echo "Order {$order->getId()} is already confirmed\n";
    }

    public function cancelOrder(Order $order): void
    {
        echo "Cancelling confirmed order {$order->getId()} - moving to cancelled state\n";
        $order->setState(new CancelledState());
    }

    public function shipOrder(Order $order): void
    {
        echo "Shipping order {$order->getId()} - moving to shipped state\n";
        $order->setState(new ShippedState());
    }

    public function deliverOrder(Order $order): void
    {
        echo "Cannot deliver order {$order->getId()} - order must be shipped first\n";
    }

    public function getStateName(): string
    {
        return 'Confirmed';
    }
}

class ShippedState implements OrderState
{
    public function processOrder(Order $order): void
    {
        echo "Order {$order->getId()} is already shipped\n";
    }

    public function cancelOrder(Order $order): void
    {
        echo "Cannot cancel order {$order->getId()} - order is already shipped\n";
    }

    public function shipOrder(Order $order): void
    {
        echo "Order {$order->getId()} is already shipped\n";
    }

    public function deliverOrder(Order $order): void
    {
        echo "Delivering order {$order->getId()} - moving to delivered state\n";
        $order->setState(new DeliveredState());
    }

    public function getStateName(): string
    {
        return 'Shipped';
    }
}

class DeliveredState implements OrderState
{
    public function processOrder(Order $order): void
    {
        echo "Order {$order->getId()} is already delivered\n";
    }

    public function cancelOrder(Order $order): void
    {
        echo "Cannot cancel order {$order->getId()} - order is already delivered\n";
    }

    public function shipOrder(Order $order): void
    {
        echo "Order {$order->getId()} is already delivered\n";
    }

    public function deliverOrder(Order $order): void
    {
        echo "Order {$order->getId()} is already delivered\n";
    }

    public function getStateName(): string
    {
        return 'Delivered';
    }
}

class CancelledState implements OrderState
{
    public function processOrder(Order $order): void
    {
        echo "Cannot process order {$order->getId()} - order is cancelled\n";
    }

    public function cancelOrder(Order $order): void
    {
        echo "Order {$order->getId()} is already cancelled\n";
    }

    public function shipOrder(Order $order): void
    {
        echo "Cannot ship order {$order->getId()} - order is cancelled\n";
    }

    public function deliverOrder(Order $order): void
    {
        echo "Cannot deliver order {$order->getId()} - order is cancelled\n";
    }

    public function getStateName(): string
    {
        return 'Cancelled';
    }
}

// Context - order
class Order
{
    private string $id;

    private string $customerName;

    private float $total;

    private OrderState $state;

    private \DateTime $createdAt;

    private \DateTime $updatedAt;

    private array $items = [];

    public function __construct(string $id, string $customerName, float $total = 0)
    {
        $this->id = $id;
        $this->customerName = $customerName;
        $this->total = $total;
        $this->state = new PendingState();
        $this->createdAt = new \DateTime();
        $this->updatedAt = new \DateTime();
    }

    public function setState(OrderState $state): void
    {
        $this->state = $state;
        $this->updatedAt = new \DateTime();
    }

    public function processOrder(): void
    {
        $this->state->processOrder($this);
    }

    public function cancelOrder(): void
    {
        $this->state->cancelOrder($this);
    }

    public function shipOrder(): void
    {
        $this->state->shipOrder($this);
    }

    public function deliverOrder(): void
    {
        $this->state->deliverOrder($this);
    }

    public function addItem(string $product, int $quantity, float $price): void
    {
        $this->items[] = [
            'product' => $product,
            'quantity' => $quantity,
            'price' => $price,
            'total' => $price * $quantity,
        ];
        $this->total += $price * $quantity;
    }

    // Getters
    public function getId(): string
    {
        return $this->id;
    }

    public function getCustomerName(): string
    {
        return $this->customerName;
    }

    public function getTotal(): float
    {
        return $this->total;
    }

    public function getState(): OrderState
    {
        return $this->state;
    }

    public function getStateName(): string
    {
        return $this->state->getStateName();
    }

    public function getCreatedAt(): \DateTime
    {
        return $this->createdAt;
    }

    public function getUpdatedAt(): \DateTime
    {
        return $this->updatedAt;
    }

    public function getItems(): array
    {
        return $this->items;
    }
}

// State factory
class OrderStateFactory
{
    public static function createState(string $stateName): OrderState
    {
        return match ($stateName) {
            'pending' => new PendingState(),
            'confirmed' => new ConfirmedState(),
            'shipped' => new ShippedState(),
            'delivered' => new DeliveredState(),
            'cancelled' => new CancelledState(),
            default => throw new \InvalidArgumentException("Unknown state: {$stateName}")
        };
    }

    /**
     * @return array<string>
     */
    public static function getAvailableStates(): array
    {
        return ['pending', 'confirmed', 'shipped', 'delivered', 'cancelled'];
    }
}

// Order manager for the demo
class OrderManager
{
    /** @var array<string, Order> */
    private array $orders = [];

    public function createOrder(string $customerName, float $total = 0): Order
    {
        $orderId = 'ORD-' . uniqid('', true);
        $order = new Order($orderId, $customerName, $total);
        $this->orders[$orderId] = $order;

        echo "Created order {$orderId} for customer {$customerName}\n";

        return $order;
    }

    public function getOrder(string $orderId): ?Order
    {
        return $this->orders[$orderId] ?? null;
    }

    /**
     * @return array<string, Order>
     */
    public function getAllOrders(): array
    {
        return $this->orders;
    }

    /**
     * @return array<string, Order>
     */
    public function getOrdersByState(string $stateName): array
    {
        $state = OrderStateFactory::createState($stateName);

        return array_filter($this->orders, function ($order) use ($state) {
            return $order->getStateName() === $state->getStateName();
        });
    }

    public function processAllPendingOrders(): void
    {
        $pendingOrders = $this->getOrdersByState('pending');

        echo 'Processing ' . \count($pendingOrders) . " pending orders...\n";

        foreach ($pendingOrders as $order) {
            $order->processOrder();
        }
    }

    /**
     * @return array<string, int>
     */
    public function getOrderStatistics(): array
    {
        $stats = [];

        foreach (OrderStateFactory::getAvailableStates() as $stateName) {
            $orders = $this->getOrdersByState($stateName);
            $stats[$stateName] = \count($orders);
        }

        return $stats;
    }
}
