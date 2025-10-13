<?php

namespace PatternsZone\Behavioral\Command;

/**
 * Command Pattern - Order Command
 * 
 * Инкапсулирует запросы как объекты, позволяя параметризовать клиентов
 * различными запросами, ставить запросы в очередь и поддерживать отмену операций.
 */

// Интерфейс команды
interface Command
{
    public function execute(): bool;
    public function undo(): bool;
    public function getDescription(): string;
}

// Получатель команд - система заказов
class OrderSystem
{
    private array $orders = [];
    private array $inventory = [];

    public function __construct()
    {
        $this->inventory = [
            'Laptop' => 10,
            'Mouse' => 50,
            'Keyboard' => 30,
            'Monitor' => 15
        ];
    }

    public function createOrder(string $orderId, string $customerName): bool
    {
        if (isset($this->orders[$orderId])) {
            return false;
        }

        $this->orders[$orderId] = [
            'id' => $orderId,
            'customer' => $customerName,
            'items' => [],
            'status' => 'created',
            'total' => 0,
            'created_at' => new \DateTime()
        ];

        echo "Order {$orderId} created for customer {$customerName}\n";
        return true;
    }

    public function addItemToOrder(string $orderId, string $product, int $quantity, float $price): bool
    {
        if (!isset($this->orders[$orderId])) {
            return false;
        }

        if (!isset($this->inventory[$product]) || $this->inventory[$product] < $quantity) {
            echo "Insufficient inventory for {$product}\n";
            return false;
        }

        $this->orders[$orderId]['items'][] = [
            'product' => $product,
            'quantity' => $quantity,
            'price' => $price,
            'total' => $price * $quantity
        ];

        $this->orders[$orderId]['total'] += $price * $quantity;
        $this->inventory[$product] -= $quantity;

        echo "Added {$quantity} x {$product} to order {$orderId}\n";
        return true;
    }

    public function removeItemFromOrder(string $orderId, string $product): bool
    {
        if (!isset($this->orders[$orderId])) {
            return false;
        }

        foreach ($this->orders[$orderId]['items'] as $index => $item) {
            if ($item['product'] === $product) {
                $quantity = $item['quantity'];
                $total = $item['total'];
                
                unset($this->orders[$orderId]['items'][$index]);
                $this->orders[$orderId]['items'] = array_values($this->orders[$orderId]['items']);
                $this->orders[$orderId]['total'] -= $total;
                $this->inventory[$product] += $quantity;

                echo "Removed {$product} from order {$orderId}\n";
                return true;
            }
        }

        return false;
    }

    public function confirmOrder(string $orderId): bool
    {
        if (!isset($this->orders[$orderId])) {
            return false;
        }

        $this->orders[$orderId]['status'] = 'confirmed';
        echo "Order {$orderId} confirmed\n";
        return true;
    }

    public function cancelOrder(string $orderId): bool
    {
        if (!isset($this->orders[$orderId])) {
            return false;
        }

        // Возвращаем товары на склад
        foreach ($this->orders[$orderId]['items'] as $item) {
            $this->inventory[$item['product']] += $item['quantity'];
        }

        $this->orders[$orderId]['status'] = 'cancelled';
        echo "Order {$orderId} cancelled\n";
        return true;
    }

    public function getOrder(string $orderId): ?array
    {
        return $this->orders[$orderId] ?? null;
    }

    public function getInventory(): array
    {
        return $this->inventory;
    }
}

// Конкретные команды
class CreateOrderCommand implements Command
{
    private OrderSystem $orderSystem;
    private string $orderId;
    private string $customerName;
    private bool $executed = false;

    public function __construct(OrderSystem $orderSystem, string $orderId, string $customerName)
    {
        $this->orderSystem = $orderSystem;
        $this->orderId = $orderId;
        $this->customerName = $customerName;
    }

    public function execute(): bool
    {
        $result = $this->orderSystem->createOrder($this->orderId, $this->customerName);
        $this->executed = $result;
        return $result;
    }

    public function undo(): bool
    {
        if (!$this->executed) {
            return false;
        }

        // В реальном приложении здесь была бы логика удаления заказа
        echo "Cannot undo order creation - order {$this->orderId} remains in system\n";
        return false;
    }

    public function getDescription(): string
    {
        return "Create order {$this->orderId} for customer {$this->customerName}";
    }
}

class AddItemCommand implements Command
{
    private OrderSystem $orderSystem;
    private string $orderId;
    private string $product;
    private int $quantity;
    private float $price;
    private bool $executed = false;

    public function __construct(OrderSystem $orderSystem, string $orderId, string $product, int $quantity, float $price)
    {
        $this->orderSystem = $orderSystem;
        $this->orderId = $orderId;
        $this->product = $product;
        $this->quantity = $quantity;
        $this->price = $price;
    }

    public function execute(): bool
    {
        $result = $this->orderSystem->addItemToOrder($this->orderId, $this->product, $this->quantity, $this->price);
        $this->executed = $result;
        return $result;
    }

    public function undo(): bool
    {
        if (!$this->executed) {
            return false;
        }

        return $this->orderSystem->removeItemFromOrder($this->orderId, $this->product);
    }

    public function getDescription(): string
    {
        return "Add {$this->quantity} x {$this->product} to order {$this->orderId}";
    }
}

class ConfirmOrderCommand implements Command
{
    private OrderSystem $orderSystem;
    private string $orderId;
    private bool $executed = false;

    public function __construct(OrderSystem $orderSystem, string $orderId)
    {
        $this->orderSystem = $orderSystem;
        $this->orderId = $orderId;
    }

    public function execute(): bool
    {
        $result = $this->orderSystem->confirmOrder($this->orderId);
        $this->executed = $result;
        return $result;
    }

    public function undo(): bool
    {
        if (!$this->executed) {
            return false;
        }

        // В реальном приложении здесь была бы логика отмены подтверждения
        echo "Cannot undo order confirmation - order {$this->orderId} remains confirmed\n";
        return false;
    }

    public function getDescription(): string
    {
        return "Confirm order {$this->orderId}";
    }
}

class CancelOrderCommand implements Command
{
    private OrderSystem $orderSystem;
    private string $orderId;
    private bool $executed = false;

    public function __construct(OrderSystem $orderSystem, string $orderId)
    {
        $this->orderSystem = $orderSystem;
        $this->orderId = $orderId;
    }

    public function execute(): bool
    {
        $result = $this->orderSystem->cancelOrder($this->orderId);
        $this->executed = $result;
        return $result;
    }

    public function undo(): bool
    {
        if (!$this->executed) {
            return false;
        }

        // В реальном приложении здесь была бы логика восстановления заказа
        echo "Cannot undo order cancellation - order {$this->orderId} remains cancelled\n";
        return false;
    }

    public function getDescription(): string
    {
        return "Cancel order {$this->orderId}";
    }
}

// Invoker - объект, который вызывает команды
class OrderInvoker
{
    private array $commandHistory = [];
    private array $undoHistory = [];

    public function executeCommand(Command $command): bool
    {
        $result = $command->execute();
        
        if ($result) {
            $this->commandHistory[] = $command;
            echo "Command executed: {$command->getDescription()}\n";
        } else {
            echo "Command failed: {$command->getDescription()}\n";
        }
        
        return $result;
    }

    public function undoLastCommand(): bool
    {
        if (empty($this->commandHistory)) {
            echo "No commands to undo\n";
            return false;
        }

        $lastCommand = array_pop($this->commandHistory);
        $result = $lastCommand->undo();
        
        if ($result) {
            $this->undoHistory[] = $lastCommand;
            echo "Command undone: {$lastCommand->getDescription()}\n";
        } else {
            echo "Cannot undo command: {$lastCommand->getDescription()}\n";
        }
        
        return $result;
    }

    public function getCommandHistory(): array
    {
        return $this->commandHistory;
    }

    public function getUndoHistory(): array
    {
        return $this->undoHistory;
    }

    public function clearHistory(): void
    {
        $this->commandHistory = [];
        $this->undoHistory = [];
    }
}

// Макрокоманда - выполняет несколько команд как одну
class MacroCommand implements Command
{
    private array $commands;

    public function __construct(array $commands)
    {
        $this->commands = $commands;
    }

    public function execute(): bool
    {
        $allSuccessful = true;
        
        foreach ($this->commands as $command) {
            if (!$command->execute()) {
                $allSuccessful = false;
            }
        }
        
        return $allSuccessful;
    }

    public function undo(): bool
    {
        $allSuccessful = true;
        
        // Отменяем команды в обратном порядке
        foreach (array_reverse($this->commands) as $command) {
            if (!$command->undo()) {
                $allSuccessful = false;
            }
        }
        
        return $allSuccessful;
    }

    public function getDescription(): string
    {
        $descriptions = array_map(fn($cmd) => $cmd->getDescription(), $this->commands);
        return "Macro command: " . implode('; ', $descriptions);
    }
}



