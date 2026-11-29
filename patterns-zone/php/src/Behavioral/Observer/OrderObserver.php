<?php

declare(strict_types=1);

namespace PatternsZone\Behavioral\Observer;

/**
 * Observer Pattern - Order Observer.
 *
 * Позволяет объектам подписываться на события и получать уведомления
 * при изменении состояния заказа.
 */

// Интерфейс наблюдателя
interface Observer
{
    public function update(Subject $subject, string $event, array $data = []): void;
}

// Интерфейс субъекта
interface Subject
{
    public function attach(Observer $observer): void;

    public function detach(Observer $observer): void;

    public function notify(string $event, array $data = []): void;
}

// Конкретный субъект - заказ
class Order implements Subject
{
    private array $observers = [];

    private string $id;

    private string $status;

    private float $total;

    private array $items = [];

    private \DateTime $createdAt;

    private \DateTime $updatedAt;

    public function __construct(string $id)
    {
        $this->id = $id;
        $this->status = 'pending';
        $this->total = 0;
        $this->createdAt = new \DateTime();
        $this->updatedAt = new \DateTime();
    }

    public function attach(Observer $observer): void
    {
        $this->observers[] = $observer;
    }

    public function detach(Observer $observer): void
    {
        $this->observers = array_filter($this->observers, function ($obs) use ($observer) {
            return $obs !== $observer;
        });
    }

    public function notify(string $event, array $data = []): void
    {
        foreach ($this->observers as $observer) {
            $observer->update($this, $event, $data);
        }
    }

    public function addItem(string $productName, float $price, int $quantity): void
    {
        $this->items[] = [
            'product' => $productName,
            'price' => $price,
            'quantity' => $quantity,
            'total' => $price * $quantity,
        ];

        $this->recalculateTotal();
        $this->updatedAt = new \DateTime();

        $this->notify('item_added', [
            'product' => $productName,
            'price' => $price,
            'quantity' => $quantity,
        ]);
    }

    public function updateStatus(string $status): void
    {
        $oldStatus = $this->status;
        $this->status = $status;
        $this->updatedAt = new \DateTime();

        $this->notify('status_changed', [
            'old_status' => $oldStatus,
            'new_status' => $status,
        ]);
    }

    public function confirm(): void
    {
        $this->updateStatus('confirmed');
        $this->notify('order_confirmed', [
            'order_id' => $this->id,
            'total' => $this->total,
        ]);
    }

    public function ship(): void
    {
        $this->updateStatus('shipped');
        $this->notify('order_shipped', [
            'order_id' => $this->id,
            'tracking_number' => 'TRK' . uniqid('', true),
        ]);
    }

    public function cancel(): void
    {
        $this->updateStatus('cancelled');
        $this->notify('order_cancelled', [
            'order_id' => $this->id,
            'reason' => 'Customer request',
        ]);
    }

    // Геттеры
    public function getId(): string
    {
        return $this->id;
    }

    public function getStatus(): string
    {
        return $this->status;
    }

    public function getTotal(): float
    {
        return $this->total;
    }

    public function getItems(): array
    {
        return $this->items;
    }

    public function getCreatedAt(): \DateTime
    {
        return $this->createdAt;
    }

    public function getUpdatedAt(): \DateTime
    {
        return $this->updatedAt;
    }

    private function recalculateTotal(): void
    {
        $this->total = array_sum(array_column($this->items, 'total'));
    }
}

// Конкретные наблюдатели
class EmailNotificationObserver implements Observer
{
    private string $adminEmail;

    public function __construct(string $adminEmail = 'admin@example.com')
    {
        $this->adminEmail = $adminEmail;
    }

    public function update(Subject $subject, string $event, array $data = []): void
    {
        if ($subject instanceof Order) {
            $this->sendEmailNotification($subject, $event, $data);
        }
    }

    private function sendEmailNotification(Order $order, string $event, array $data): void
    {
        $subject = "Order Update: {$order->getId()}";
        $message = $this->getMessageForEvent($event, $order, $data);

        echo "EMAIL SENT to {$this->adminEmail}:\n";
        echo "Subject: {$subject}\n";
        echo "Message: {$message}\n\n";
    }

    private function getMessageForEvent(string $event, Order $order, array $data): string
    {
        return match ($event) {
            'item_added' => "Item '{$data['product']}' added to order {$order->getId()}",
            'status_changed' => "Order {$order->getId()} status changed from {$data['old_status']} to {$data['new_status']}",
            'order_confirmed' => "Order {$order->getId()} confirmed with total {$order->getTotal()}€",
            'order_shipped' => "Order {$order->getId()} shipped with tracking number {$data['tracking_number']}",
            'order_cancelled' => "Order {$order->getId()} cancelled. Reason: {$data['reason']}",
            default => "Order {$order->getId()} updated"
        };
    }
}

class InventoryObserver implements Observer
{
    private array $inventory = [];

    public function __construct()
    {
        // Инициализируем склад
        $this->inventory = [
            'Laptop' => 10,
            'Mouse' => 50,
            'Keyboard' => 30,
            'Monitor' => 15,
        ];
    }

    public function update(Subject $subject, string $event, array $data = []): void
    {
        if ($subject instanceof Order) {
            $this->handleInventoryUpdate($subject, $event, $data);
        }
    }

    public function getInventory(): array
    {
        return $this->inventory;
    }

    private function handleInventoryUpdate(Order $order, string $event, array $data): void
    {
        switch ($event) {
            case 'item_added':
                $this->reserveItem($data['product'], $data['quantity']);

                break;

            case 'order_confirmed':
                $this->commitReservation($order);

                break;

            case 'order_cancelled':
                $this->releaseReservation($order);

                break;
        }
    }

    private function reserveItem(string $product, int $quantity): void
    {
        if (isset($this->inventory[$product]) && $this->inventory[$product] >= $quantity) {
            $this->inventory[$product] -= $quantity;
            echo "INVENTORY: Reserved {$quantity} units of {$product}. Remaining: {$this->inventory[$product]}\n";
        } else {
            echo "INVENTORY: Cannot reserve {$quantity} units of {$product}. Not enough stock.\n";
        }
    }

    private function commitReservation(Order $order): void
    {
        echo "INVENTORY: Committed reservation for order {$order->getId()}\n";
    }

    private function releaseReservation(Order $order): void
    {
        foreach ($order->getItems() as $item) {
            $this->inventory[$item['product']] += $item['quantity'];
            echo "INVENTORY: Released {$item['quantity']} units of {$item['product']}. Stock: {$this->inventory[$item['product']]}\n";
        }
    }
}

class AnalyticsObserver implements Observer
{
    private array $analytics = [];

    public function __construct()
    {
        $this->analytics = [
            'orders_created' => 0,
            'orders_confirmed' => 0,
            'orders_shipped' => 0,
            'orders_cancelled' => 0,
            'total_revenue' => 0,
        ];
    }

    public function update(Subject $subject, string $event, array $data = []): void
    {
        if ($subject instanceof Order) {
            $this->updateAnalytics($event, $subject);
        }
    }

    public function getAnalytics(): array
    {
        return $this->analytics;
    }

    private function updateAnalytics(string $event, Order $order): void
    {
        switch ($event) {
            case 'order_confirmed':
                $this->analytics['orders_confirmed']++;
                $this->analytics['total_revenue'] += $order->getTotal();

                break;

            case 'order_shipped':
                $this->analytics['orders_shipped']++;

                break;

            case 'order_cancelled':
                $this->analytics['orders_cancelled']++;

                break;
        }

        echo "ANALYTICS: {$event} - Total confirmed orders: {$this->analytics['orders_confirmed']}, Revenue: {$this->analytics['total_revenue']}€\n";
    }
}

class LoggingObserver implements Observer
{
    private array $logs = [];

    public function update(Subject $subject, string $event, array $data = []): void
    {
        if ($subject instanceof Order) {
            $logEntry = [
                'timestamp' => date('Y-m-d H:i:s'),
                'order_id' => $subject->getId(),
                'event' => $event,
                'data' => $data,
            ];

            $this->logs[] = $logEntry;
            echo 'LOG: ' . json_encode($logEntry) . "\n";
        }
    }

    public function getLogs(): array
    {
        return $this->logs;
    }

    public function clearLogs(): void
    {
        $this->logs = [];
    }
}
