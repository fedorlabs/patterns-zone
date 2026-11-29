<?php

declare(strict_types=1);

namespace PatternsZone\Behavioral\Memento;

/**
 * Memento Pattern - Order Memento.
 *
 * Allows saving and restoring previous object states
 * without violating encapsulation.
 */

// State snapshot interface
/**
 * @phpstan-type OrderItem array{product: string, quantity: int, price: float, total: float}
 * @phpstan-type OrderNote array{note: string, timestamp: \DateTime}
 * @phpstan-type OrderState array{id: string, customer_name: string, status: string, total: float, items: array<OrderItem>, created_at: \DateTime, updated_at: \DateTime, notes: array<OrderNote>}
 */
interface MementoInterface
{
    /**
     * @phpstan-return OrderState
     */
    public function getState(): array;

    public function getTimestamp(): \DateTime;

    public function getDescription(): string;
}

// Order state snapshot
/**
 * @phpstan-import-type OrderState from MementoInterface
 */
class OrderMemento implements MementoInterface
{
    /** @phpstan-var OrderState */
    private array $state;

    private \DateTime $timestamp;

    private string $description;

    /**
     * @phpstan-param OrderState $state
     */
    public function __construct(array $state, string $description = '')
    {
        $this->state = $state;
        $this->timestamp = new \DateTime();
        $this->description = $description;
    }

    /**
     * @phpstan-return OrderState
     */
    public function getState(): array
    {
        return $this->state;
    }

    public function getTimestamp(): \DateTime
    {
        return $this->timestamp;
    }

    public function getDescription(): string
    {
        return $this->description;
    }
}

// Snapshot creation interface
interface OriginatorInterface
{
    public function createMemento(string $description = ''): MementoInterface;

    public function restoreFromMemento(MementoInterface $memento): void;
}

// Order - the object whose state needs saving
/**
 * @phpstan-import-type OrderItem from MementoInterface
 * @phpstan-import-type OrderNote from MementoInterface
 */
class Order implements OriginatorInterface
{
    private string $id;

    private string $customerName;

    private string $status;

    private float $total;

    /** @phpstan-var array<OrderItem> */
    private array $items;

    private \DateTime $createdAt;

    private \DateTime $updatedAt;

    /** @phpstan-var array<OrderNote> */
    private array $notes;

    public function __construct(string $id, string $customerName)
    {
        $this->id = $id;
        $this->customerName = $customerName;
        $this->status = 'pending';
        $this->total = 0;
        $this->items = [];
        $this->createdAt = new \DateTime();
        $this->updatedAt = new \DateTime();
        $this->notes = [];
    }

    public function createMemento(string $description = ''): MementoInterface
    {
        $state = [
            'id' => $this->id,
            'customer_name' => $this->customerName,
            'status' => $this->status,
            'total' => $this->total,
            'items' => $this->items,
            'created_at' => $this->createdAt,
            'updated_at' => $this->updatedAt,
            'notes' => $this->notes,
        ];

        return new OrderMemento($state, $description);
    }

    public function restoreFromMemento(MementoInterface $memento): void
    {
        $state = $memento->getState();

        $this->id = $state['id'];
        $this->customerName = $state['customer_name'];
        $this->status = $state['status'];
        $this->total = $state['total'];
        $this->items = $state['items'];
        $this->createdAt = $state['created_at'];
        $this->updatedAt = $state['updated_at'];
        $this->notes = $state['notes'];

        echo "Order {$this->id} restored from snapshot: {$memento->getDescription()}\n";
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
        $this->updatedAt = new \DateTime();
    }

    public function removeItem(string $product): bool
    {
        foreach ($this->items as $index => $item) {
            if ($item['product'] === $product) {
                $this->total -= $item['total'];
                unset($this->items[$index]);
                $this->items = array_values($this->items);
                $this->updatedAt = new \DateTime();

                return true;
            }
        }

        return false;
    }

    public function updateStatus(string $status): void
    {
        $this->status = $status;
        $this->updatedAt = new \DateTime();
    }

    public function addNote(string $note): void
    {
        $this->notes[] = [
            'note' => $note,
            'timestamp' => new \DateTime(),
        ];
        $this->updatedAt = new \DateTime();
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

    public function getStatus(): string
    {
        return $this->status;
    }

    public function getTotal(): float
    {
        return $this->total;
    }

    /**
     * @phpstan-return array<OrderItem>
     */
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

    /**
     * @phpstan-return array<OrderNote>
     */
    public function getNotes(): array
    {
        return $this->notes;
    }
}

// Snapshot caretaker
class OrderCaretaker
{
    /** @var array<MementoInterface> */
    private array $mementos = [];

    private Order $order;

    public function __construct(Order $order)
    {
        $this->order = $order;
    }

    public function saveSnapshot(string $description = ''): void
    {
        $memento = $this->order->createMemento($description);
        $this->mementos[] = $memento;
        echo "Snapshot saved: {$description}\n";
    }

    public function restoreLastSnapshot(): bool
    {
        if (empty($this->mementos)) {
            echo "No snapshots available to restore\n";

            return false;
        }

        $memento = array_pop($this->mementos);
        $this->order->restoreFromMemento($memento);

        return true;
    }

    public function restoreSnapshot(int $index): bool
    {
        if (!isset($this->mementos[$index])) {
            echo "Snapshot at index {$index} not found\n";

            return false;
        }

        $memento = $this->mementos[$index];
        $this->order->restoreFromMemento($memento);

        // Remove all snapshots after the restored one
        $this->mementos = \array_slice($this->mementos, 0, $index);

        return true;
    }

    /**
     * @return array<MementoInterface>
     */
    public function getSnapshots(): array
    {
        return $this->mementos;
    }

    public function getSnapshotsCount(): int
    {
        return \count($this->mementos);
    }

    public function clearSnapshots(): void
    {
        $this->mementos = [];
        echo "All snapshots cleared\n";
    }

    /**
     * @return array<array{index: int|string, description: string, timestamp: string}>
     */
    public function getSnapshotInfo(): array
    {
        $info = [];
        foreach ($this->mementos as $index => $memento) {
            $info[] = [
                'index' => $index,
                'description' => $memento->getDescription(),
                'timestamp' => $memento->getTimestamp()->format('Y-m-d H:i:s'),
            ];
        }

        return $info;
    }
}

// Extended caretaker with limits
class LimitedOrderCaretaker extends OrderCaretaker
{
    private int $maxSnapshots;

    public function __construct(Order $order, int $maxSnapshots = 10)
    {
        parent::__construct($order);
        $this->maxSnapshots = $maxSnapshots;
    }

    public function saveSnapshot(string $description = ''): void
    {
        parent::saveSnapshot($description);

        // Remove old snapshots when the limit is exceeded
        if ($this->getSnapshotsCount() > $this->maxSnapshots) {
            $snapshots = $this->getSnapshots();
            $this->clearSnapshots();

            // Keep only the latest snapshots
            $recentSnapshots = \array_slice($snapshots, -$this->maxSnapshots);
            foreach ($recentSnapshots as $snapshot) {
                parent::saveSnapshot($snapshot->getDescription());
            }
        }
    }
}

// Snapshot manager for multiple orders
class OrderSnapshotManager
{
    /** @var array<string, OrderCaretaker> */
    private array $caretakers = [];

    public function createCaretaker(Order $order, int $maxSnapshots = 10): OrderCaretaker
    {
        $caretaker = new LimitedOrderCaretaker($order, $maxSnapshots);
        $this->caretakers[$order->getId()] = $caretaker;

        return $caretaker;
    }

    public function getCaretaker(string $orderId): ?OrderCaretaker
    {
        return $this->caretakers[$orderId] ?? null;
    }

    public function saveSnapshotForOrder(string $orderId, string $description = ''): bool
    {
        $caretaker = $this->getCaretaker($orderId);
        if ($caretaker) {
            $caretaker->saveSnapshot($description);

            return true;
        }

        return false;
    }

    public function restoreSnapshotForOrder(string $orderId, int $index = -1): bool
    {
        $caretaker = $this->getCaretaker($orderId);
        if ($caretaker) {
            if ($index === -1) {
                return $caretaker->restoreLastSnapshot();
            }

            return $caretaker->restoreSnapshot($index);
        }

        return false;
    }

    /**
     * @return array<string, array<array{index: int|string, description: string, timestamp: string}>>
     */
    public function getAllSnapshotsInfo(): array
    {
        $info = [];
        foreach ($this->caretakers as $orderId => $caretaker) {
            $info[$orderId] = $caretaker->getSnapshotInfo();
        }

        return $info;
    }
}

// Demo class
