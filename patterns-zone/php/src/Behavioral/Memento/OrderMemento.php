<?php

namespace PatternsZone\Behavioral\Memento;

/**
 * Memento Pattern - Order Memento
 *
 * Позволяет сохранять и восстанавливать предыдущие состояния объекта
 * без нарушения инкапсуляции.
 */

// Интерфейс снимка состояния
interface MementoInterface
{
    public function getState(): array;
    public function getTimestamp(): \DateTime;
    public function getDescription(): string;
}

// Снимок состояния заказа
class OrderMemento implements MementoInterface
{
    private array $state;
    private \DateTime $timestamp;
    private string $description;

    public function __construct(array $state, string $description = '')
    {
        $this->state = $state;
        $this->timestamp = new \DateTime();
        $this->description = $description;
    }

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

// Интерфейс для создания снимков
interface OriginatorInterface
{
    public function createMemento(string $description = ''): MementoInterface;
    public function restoreFromMemento(MementoInterface $memento): void;
}

// Заказ - объект, состояние которого нужно сохранять
class Order implements OriginatorInterface
{
    private string $id;
    private string $customerName;
    private string $status;
    private float $total;
    private array $items;
    private \DateTime $createdAt;
    private \DateTime $updatedAt;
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

    // Геттеры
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
    public function getNotes(): array
    {
        return $this->notes;
    }
}

// Хранитель снимков
class OrderCaretaker
{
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
        if (! isset($this->mementos[$index])) {
            echo "Snapshot at index {$index} not found\n";

            return false;
        }

        $memento = $this->mementos[$index];
        $this->order->restoreFromMemento($memento);

        // Удаляем все снимки после восстановленного
        $this->mementos = array_slice($this->mementos, 0, $index);

        return true;
    }

    public function getSnapshots(): array
    {
        return $this->mementos;
    }

    public function getSnapshotsCount(): int
    {
        return count($this->mementos);
    }

    public function clearSnapshots(): void
    {
        $this->mementos = [];
        echo "All snapshots cleared\n";
    }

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

// Расширенный хранитель с ограничениями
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

        // Удаляем старые снимки, если превышен лимит
        if ($this->getSnapshotsCount() > $this->maxSnapshots) {
            $snapshots = $this->getSnapshots();
            $this->clearSnapshots();

            // Оставляем только последние снимки
            $recentSnapshots = array_slice($snapshots, -$this->maxSnapshots);
            foreach ($recentSnapshots as $snapshot) {
                parent::saveSnapshot($snapshot->getDescription());
            }
        }
    }
}

// Менеджер снимков для множественных заказов
class OrderSnapshotManager
{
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
            } else {
                return $caretaker->restoreSnapshot($index);
            }
        }

        return false;
    }

    public function getAllSnapshotsInfo(): array
    {
        $info = [];
        foreach ($this->caretakers as $orderId => $caretaker) {
            $info[$orderId] = $caretaker->getSnapshotInfo();
        }

        return $info;
    }
}

// Демонстрационный класс
class OrderMementoDemo
{
    public function demonstrateMemento(): void
    {
        echo "=== ДЕМОНСТРАЦИЯ СНИМКА СОСТОЯНИЯ ===\n\n";

        // Создаем заказ
        $order = new Order('ORD-001', 'John Doe');
        $caretaker = new OrderCaretaker($order);

        echo "--- Initial Order State ---\n";
        $this->displayOrder($order);

        // Сохраняем начальное состояние
        $caretaker->saveSnapshot('Initial order created');

        // Добавляем товары
        echo "\n--- Adding Items ---\n";
        $order->addItem('Laptop', 1, 999.99);
        $order->addItem('Mouse', 2, 25.99);
        $caretaker->saveSnapshot('Items added');

        $this->displayOrder($order);

        // Изменяем статус
        echo "\n--- Updating Status ---\n";
        $order->updateStatus('confirmed');
        $order->addNote('Customer confirmed the order');
        $caretaker->saveSnapshot('Order confirmed');

        $this->displayOrder($order);

        // Добавляем еще товар
        echo "\n--- Adding More Items ---\n";
        $order->addItem('Keyboard', 1, 75.99);
        $caretaker->saveSnapshot('Keyboard added');

        $this->displayOrder($order);

        // Показываем историю снимков
        echo "\n--- Snapshot History ---\n";
        $this->displaySnapshots($caretaker);

        // Восстанавливаем предыдущее состояние
        echo "\n--- Restoring Previous State ---\n";
        $caretaker->restoreLastSnapshot();
        $this->displayOrder($order);

        // Восстанавливаем конкретный снимок
        echo "\n--- Restoring Specific Snapshot ---\n";
        $caretaker->restoreSnapshot(1); // Восстанавливаем состояние "Items added"
        $this->displayOrder($order);
    }

    private function displayOrder(Order $order): void
    {
        echo "Order ID: {$order->getId()}\n";
        echo "Customer: {$order->getCustomerName()}\n";
        echo "Status: {$order->getStatus()}\n";
        echo "Total: {$order->getTotal()}€\n";
        echo "Items: " . count($order->getItems()) . "\n";
        echo "Notes: " . count($order->getNotes()) . "\n";
        echo "Updated: {$order->getUpdatedAt()->format('Y-m-d H:i:s')}\n";
    }

    private function displaySnapshots(OrderCaretaker $caretaker): void
    {
        $snapshots = $caretaker->getSnapshotInfo();
        foreach ($snapshots as $snapshot) {
            echo "Index {$snapshot['index']}: {$snapshot['description']} ({$snapshot['timestamp']})\n";
        }
    }
}
