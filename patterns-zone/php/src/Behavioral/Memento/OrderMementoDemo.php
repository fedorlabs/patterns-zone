<?php

declare(strict_types=1);

namespace PatternsZone\Behavioral\Memento;

class OrderMementoDemo
{
    public function demonstrateMemento(): void
    {
        echo "=== MEMENTO DEMO ===\n\n";

        // Create an order
        $order = new Order('ORD-001', 'John Doe');
        $caretaker = new OrderCaretaker($order);

        echo "--- Initial Order State ---\n";
        $this->displayOrder($order);

        // Save the initial state
        $caretaker->saveSnapshot('Initial order created');

        // Add products
        echo "\n--- Adding Items ---\n";
        $order->addItem('Laptop', 1, 999.99);
        $order->addItem('Mouse', 2, 25.99);
        $caretaker->saveSnapshot('Items added');

        $this->displayOrder($order);

        // Change the status
        echo "\n--- Updating Status ---\n";
        $order->updateStatus('confirmed');
        $order->addNote('Customer confirmed the order');
        $caretaker->saveSnapshot('Order confirmed');

        $this->displayOrder($order);

        // Add another product
        echo "\n--- Adding More Items ---\n";
        $order->addItem('Keyboard', 1, 75.99);
        $caretaker->saveSnapshot('Keyboard added');

        $this->displayOrder($order);

        // Show snapshot history
        echo "\n--- Snapshot History ---\n";
        $this->displaySnapshots($caretaker);

        // Restore the previous state
        echo "\n--- Restoring Previous State ---\n";
        $caretaker->restoreLastSnapshot();
        $this->displayOrder($order);

        // Restore a specific snapshot
        echo "\n--- Restoring Specific Snapshot ---\n";
        $caretaker->restoreSnapshot(1); // Restore the "Items added" state
        $this->displayOrder($order);
    }

    private function displayOrder(Order $order): void
    {
        echo "Order ID: {$order->getId()}\n";
        echo "Customer: {$order->getCustomerName()}\n";
        echo "Status: {$order->getStatus()}\n";
        echo "Total: {$order->getTotal()}€\n";
        echo 'Items: ' . \count($order->getItems()) . "\n";
        echo 'Notes: ' . \count($order->getNotes()) . "\n";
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
