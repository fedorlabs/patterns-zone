<?php

declare(strict_types=1);

namespace PatternsZone\Behavioral\Visitor;

class VisitorDemo
{
    public function demonstrateVisitor(): void
    {
        echo "=== ДЕМОНСТРАЦИЯ ПОСЕТИТЕЛЯ ===\n\n";

        // Создаем продукты
        $book = new Book('PHP Design Patterns', 29.99, 'Complete guide to design patterns', 'John Doe', '978-1234567890', 350);
        $book->setStock(10);

        $laptop = new Electronics('MacBook Pro', 1999.99, 'Professional laptop', 'Apple', 'M2 Pro', 24);
        $laptop->setStock(5);

        $shirt = new Clothing('T-Shirt', 19.99, 'Comfortable cotton t-shirt', 'M', 'Black', '100% Cotton');
        $shirt->setStock(20);

        // Создаем заказ
        $order = new Order('ORD-001', 'John Doe');
        $order->addItem($book, 1);
        $order->addItem($laptop, 1);

        // Создаем менеджер отчетов
        $reportManager = new ReportManager();
        $reportManager->addElement($book);
        $reportManager->addElement($laptop);
        $reportManager->addElement($shirt);
        $reportManager->addElement($order);

        // Генерируем различные отчеты
        echo "--- Inventory Report ---\n";
        $inventoryVisitor = new InventoryReportVisitor();
        $inventoryReport = $reportManager->generateReport($inventoryVisitor);
        foreach ($inventoryReport as $line) {
            echo $line . "\n";
        }

        echo "\n--- Price Report ---\n";
        $priceVisitor = new PriceReportVisitor();
        $priceReport = $reportManager->generateReport($priceVisitor);
        foreach ($priceReport as $line) {
            echo $line . "\n";
        }
        echo "Total Stock Value: {$priceVisitor->getTotalValue()}€\n";

        echo "\n--- JSON Report ---\n";
        $jsonVisitor = new JSONReportVisitor();
        $reportManager->generateReport($jsonVisitor);
        echo $jsonVisitor->getJSONReport() . "\n";
    }
}
