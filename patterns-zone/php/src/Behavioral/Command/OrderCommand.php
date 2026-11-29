<?php

declare(strict_types=1);

namespace PatternsZone\Behavioral\Command;

/**
 * Command Pattern - Order Command.
 *
 * Encapsulates requests as objects, letting you parameterize clients
 * with different requests, queue them and support undo.
 */

// Command interface
interface Command
{
    public function execute(): bool;

    public function undo(): bool;

    public function getDescription(): string;
}

// Command receiver - order system
/**
 * @phpstan-type OrderItem array{product: string, quantity: int, price: float, total: float}
 * @phpstan-type OrderData array{id: string, customer: string, items: array<OrderItem>, status: string, total: float, created_at: \DateTime}
 */
class OrderSystem
{
    /** @var array<string, OrderData> */
    private array $orders = [];

    /** @var array<string, int> */
    private array $inventory = [];

    public function __construct()
    {
        $this->inventory = [
            'Laptop' => 10,
            'Mouse' => 50,
            'Keyboard' => 30,
            'Monitor' => 15,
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
            'total' => 0.0,
            'created_at' => new \DateTime(),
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
            'total' => $price * $quantity,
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

        $order = $this->orders[$orderId];

        foreach ($order['items'] as $index => $item) {
            if ($item['product'] === $product) {
                $quantity = $item['quantity'];
                $total = $item['total'];

                unset($order['items'][$index]);
                $order['items'] = array_values($order['items']);
                $order['total'] -= $total;
                $this->orders[$orderId] = $order;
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

        // Return products to inventory
        foreach ($this->orders[$orderId]['items'] as $item) {
            $this->inventory[$item['product']] += $item['quantity'];
        }

        $this->orders[$orderId]['status'] = 'cancelled';
        echo "Order {$orderId} cancelled\n";

        return true;
    }

    /**
     * @phpstan-return OrderData|null
     */
    public function getOrder(string $orderId): ?array
    {
        return $this->orders[$orderId] ?? null;
    }

    /**
     * @return array<string, int>
     */
    public function getInventory(): array
    {
        return $this->inventory;
    }
}

// Concrete commands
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

        // A real application would have order deletion logic here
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

        // A real application would have confirmation rollback logic here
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

        // A real application would have order restoration logic here
        echo "Cannot undo order cancellation - order {$this->orderId} remains cancelled\n";

        return false;
    }

    public function getDescription(): string
    {
        return "Cancel order {$this->orderId}";
    }
}

// Invoker - the object that invokes commands
class OrderInvoker
{
    /** @var array<Command> */
    private array $commandHistory = [];

    /** @var array<Command> */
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

    /**
     * @return array<Command>
     */
    public function getCommandHistory(): array
    {
        return $this->commandHistory;
    }

    /**
     * @return array<Command>
     */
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

// Macro command - executes several commands as one
class MacroCommand implements Command
{
    /** @var array<Command> */
    private array $commands;

    /**
     * @param array<Command> $commands
     */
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

        // Undo commands in reverse order
        foreach (array_reverse($this->commands) as $command) {
            if (!$command->undo()) {
                $allSuccessful = false;
            }
        }

        return $allSuccessful;
    }

    public function getDescription(): string
    {
        $descriptions = array_map(fn ($cmd) => $cmd->getDescription(), $this->commands);

        return 'Macro command: ' . implode('; ', $descriptions);
    }
}
