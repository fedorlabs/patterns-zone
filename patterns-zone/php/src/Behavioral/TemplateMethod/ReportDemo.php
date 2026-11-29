<?php

declare(strict_types=1);

namespace PatternsZone\Behavioral\TemplateMethod;

class ReportDemo
{
    public function demonstrateReports(): void
    {
        $sampleData = [
            'orders' => [
                ['id' => 'ORD-001', 'customer' => 'John Doe', 'total' => 99.99, 'status' => 'shipped'],
                ['id' => 'ORD-002', 'customer' => 'Jane Smith', 'total' => 149.50, 'status' => 'delivered'],
                ['id' => 'ORD-003', 'customer' => 'Bob Johnson', 'total' => 75.25, 'status' => 'pending'],
            ],
            'products' => [
                ['name' => 'Laptop', 'price' => 999.99, 'stock' => 10, 'category' => 'Electronics'],
                ['name' => 'Mouse', 'price' => 29.99, 'stock' => 50, 'category' => 'Electronics'],
                ['name' => 'Book', 'price' => 19.99, 'stock' => 100, 'category' => 'Books'],
            ],
            'customers' => [
                ['id' => 'CUST-001', 'name' => 'John Doe', 'email' => 'john@example.com', 'orders_count' => 5],
                ['id' => 'CUST-002', 'name' => 'Jane Smith', 'email' => 'jane@example.com', 'orders_count' => 3],
                ['id' => 'CUST-003', 'name' => 'Bob Johnson', 'email' => 'bob@example.com', 'orders_count' => 1],
            ],
        ];

        echo "=== ДЕМОНСТРАЦИЯ ШАБЛОННОГО МЕТОДА ===\n\n";

        foreach (ReportFactory::getAvailableTypes() as $type) {
            echo "--- {$type} Report ---\n";
            $report = ReportFactory::createReport($type);
            echo $report->generateReport($sampleData);
            echo "\n" . str_repeat('=', 50) . "\n\n";
        }
    }
}
