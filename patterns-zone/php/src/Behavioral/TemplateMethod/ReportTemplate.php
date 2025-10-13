<?php

namespace PatternsZone\Behavioral\TemplateMethod;

/**
 * Template Method Pattern - Report Template
 * 
 * Определяет скелет алгоритма в базовом классе, позволяя подклассам
 * переопределять отдельные шаги алгоритма без изменения его структуры.
 */

// Абстрактный класс с шаблонным методом
abstract class ReportTemplate
{
    // Шаблонный метод - определяет структуру алгоритма
    final public function generateReport(array $data): string
    {
        $report = $this->createHeader();
        $report .= $this->createTitle();
        $report .= $this->createBody($data);
        $report .= $this->createFooter();
        
        return $report;
    }

    // Абстрактные методы, которые должны быть реализованы подклассами
    abstract protected function createHeader(): string;
    abstract protected function createTitle(): string;
    abstract protected function createBody(array $data): string;
    abstract protected function createFooter(): string;

    // Хук-методы (могут быть переопределены, но не обязательны)
    protected function addTimestamp(): bool
    {
        return true;
    }

    protected function addPageNumbers(): bool
    {
        return false;
    }

    // Общие методы
    protected function formatDate(\DateTime $date): string
    {
        return $date->format('Y-m-d H:i:s');
    }

    protected function formatCurrency(float $amount): string
    {
        return number_format($amount, 2) . '€';
    }
}

// Конкретная реализация - HTML отчет
class HTMLReport extends ReportTemplate
{
    protected function createHeader(): string
    {
        return "<!DOCTYPE html>\n<html>\n<head>\n<meta charset='UTF-8'>\n<title>E-commerce Report</title>\n</head>\n<body>\n";
    }

    protected function createTitle(): string
    {
        $title = "<h1>E-commerce Report</h1>\n";
        
        if ($this->addTimestamp()) {
            $title .= "<p>Generated on: " . $this->formatDate(new \DateTime()) . "</p>\n";
        }
        
        return $title;
    }

    protected function createBody(array $data): string
    {
        $body = "<div class='report-content'>\n";
        
        if (isset($data['orders'])) {
            $body .= $this->createOrdersSection($data['orders']);
        }
        
        if (isset($data['products'])) {
            $body .= $this->createProductsSection($data['products']);
        }
        
        if (isset($data['customers'])) {
            $body .= $this->createCustomersSection($data['customers']);
        }
        
        $body .= "</div>\n";
        return $body;
    }

    protected function createFooter(): string
    {
        $footer = "<footer>\n";
        $footer .= "<p>© 2024 E-commerce Platform</p>\n";
        
        if ($this->addPageNumbers()) {
            $footer .= "<p>Page 1 of 1</p>\n";
        }
        
        $footer .= "</footer>\n</body>\n</html>";
        return $footer;
    }

    private function createOrdersSection(array $orders): string
    {
        $html = "<h2>Orders Summary</h2>\n";
        $html .= "<table border='1'>\n";
        $html .= "<tr><th>Order ID</th><th>Customer</th><th>Total</th><th>Status</th></tr>\n";
        
        foreach ($orders as $order) {
            $html .= sprintf(
                "<tr><td>%s</td><td>%s</td><td>%s</td><td>%s</td></tr>\n",
                $order['id'],
                $order['customer'],
                $this->formatCurrency($order['total']),
                $order['status']
            );
        }
        
        $html .= "</table>\n";
        return $html;
    }

    private function createProductsSection(array $products): string
    {
        $html = "<h2>Products Summary</h2>\n";
        $html .= "<table border='1'>\n";
        $html .= "<tr><th>Product</th><th>Price</th><th>Stock</th><th>Category</th></tr>\n";
        
        foreach ($products as $product) {
            $html .= sprintf(
                "<tr><td>%s</td><td>%s</td><td>%d</td><td>%s</td></tr>\n",
                $product['name'],
                $this->formatCurrency($product['price']),
                $product['stock'],
                $product['category']
            );
        }
        
        $html .= "</table>\n";
        return $html;
    }

    private function createCustomersSection(array $customers): string
    {
        $html = "<h2>Customers Summary</h2>\n";
        $html .= "<table border='1'>\n";
        $html .= "<tr><th>Customer ID</th><th>Name</th><th>Email</th><th>Orders Count</th></tr>\n";
        
        foreach ($customers as $customer) {
            $html .= sprintf(
                "<tr><td>%s</td><td>%s</td><td>%s</td><td>%d</td></tr>\n",
                $customer['id'],
                $customer['name'],
                $customer['email'],
                $customer['orders_count']
            );
        }
        
        $html .= "</table>\n";
        return $html;
    }
}

// Конкретная реализация - JSON отчет
class JSONReport extends ReportTemplate
{
    protected function createHeader(): string
    {
        return "{\n";
    }

    protected function createTitle(): string
    {
        $title = '  "title": "E-commerce Report",' . "\n";
        
        if ($this->addTimestamp()) {
            $title .= '  "generated_at": "' . $this->formatDate(new \DateTime()) . '",' . "\n";
        }
        
        return $title;
    }

    protected function createBody(array $data): string
    {
        $body = '  "data": {' . "\n";
        
        if (isset($data['orders'])) {
            $body .= '    "orders": ' . json_encode($data['orders'], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . ",\n";
        }
        
        if (isset($data['products'])) {
            $body .= '    "products": ' . json_encode($data['products'], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . ",\n";
        }
        
        if (isset($data['customers'])) {
            $body .= '    "customers": ' . json_encode($data['customers'], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . "\n";
        }
        
        $body .= '  }' . "\n";
        return $body;
    }

    protected function createFooter(): string
    {
        $footer = '  "footer": {' . "\n";
        $footer .= '    "copyright": "© 2024 E-commerce Platform"' . "\n";
        
        if ($this->addPageNumbers()) {
            $footer .= '    "page_info": "Page 1 of 1"' . "\n";
        }
        
        $footer .= '  }' . "\n";
        $footer .= '}';
        return $footer;
    }
}

// Конкретная реализация - CSV отчет
class CSVReport extends ReportTemplate
{
    protected function createHeader(): string
    {
        return "";
    }

    protected function createTitle(): string
    {
        $title = "E-commerce Report\n";
        
        if ($this->addTimestamp()) {
            $title .= "Generated on: " . $this->formatDate(new \DateTime()) . "\n";
        }
        
        $title .= "\n";
        return $title;
    }

    protected function createBody(array $data): string
    {
        $body = "";
        
        if (isset($data['orders'])) {
            $body .= $this->createOrdersCSV($data['orders']);
        }
        
        if (isset($data['products'])) {
            $body .= $this->createProductsCSV($data['products']);
        }
        
        if (isset($data['customers'])) {
            $body .= $this->createCustomersCSV($data['customers']);
        }
        
        return $body;
    }

    protected function createFooter(): string
    {
        $footer = "\n";
        $footer .= "© 2024 E-commerce Platform\n";
        
        if ($this->addPageNumbers()) {
            $footer .= "Page 1 of 1\n";
        }
        
        return $footer;
    }

    private function createOrdersCSV(array $orders): string
    {
        $csv = "Orders Summary\n";
        $csv .= "Order ID,Customer,Total,Status\n";
        
        foreach ($orders as $order) {
            $csv .= sprintf(
                "%s,%s,%s,%s\n",
                $order['id'],
                $order['customer'],
                $this->formatCurrency($order['total']),
                $order['status']
            );
        }
        
        $csv .= "\n";
        return $csv;
    }

    private function createProductsCSV(array $products): string
    {
        $csv = "Products Summary\n";
        $csv .= "Product,Price,Stock,Category\n";
        
        foreach ($products as $product) {
            $csv .= sprintf(
                "%s,%s,%d,%s\n",
                $product['name'],
                $this->formatCurrency($product['price']),
                $product['stock'],
                $product['category']
            );
        }
        
        $csv .= "\n";
        return $csv;
    }

    private function createCustomersCSV(array $customers): string
    {
        $csv = "Customers Summary\n";
        $csv .= "Customer ID,Name,Email,Orders Count\n";
        
        foreach ($customers as $customer) {
            $csv .= sprintf(
                "%s,%s,%s,%d\n",
                $customer['id'],
                $customer['name'],
                $customer['email'],
                $customer['orders_count']
            );
        }
        
        $csv .= "\n";
        return $csv;
    }
}

// Фабрика отчетов
class ReportFactory
{
    public static function createReport(string $type): ReportTemplate
    {
        return match ($type) {
            'html' => new HTMLReport(),
            'json' => new JSONReport(),
            'csv' => new CSVReport(),
            default => throw new \InvalidArgumentException("Unknown report type: {$type}")
        };
    }

    public static function getAvailableTypes(): array
    {
        return ['html', 'json', 'csv'];
    }
}

// Демонстрационный класс
class ReportDemo
{
    public function demonstrateReports(): void
    {
        $sampleData = [
            'orders' => [
                ['id' => 'ORD-001', 'customer' => 'John Doe', 'total' => 99.99, 'status' => 'shipped'],
                ['id' => 'ORD-002', 'customer' => 'Jane Smith', 'total' => 149.50, 'status' => 'delivered'],
                ['id' => 'ORD-003', 'customer' => 'Bob Johnson', 'total' => 75.25, 'status' => 'pending']
            ],
            'products' => [
                ['name' => 'Laptop', 'price' => 999.99, 'stock' => 10, 'category' => 'Electronics'],
                ['name' => 'Mouse', 'price' => 29.99, 'stock' => 50, 'category' => 'Electronics'],
                ['name' => 'Book', 'price' => 19.99, 'stock' => 100, 'category' => 'Books']
            ],
            'customers' => [
                ['id' => 'CUST-001', 'name' => 'John Doe', 'email' => 'john@example.com', 'orders_count' => 5],
                ['id' => 'CUST-002', 'name' => 'Jane Smith', 'email' => 'jane@example.com', 'orders_count' => 3],
                ['id' => 'CUST-003', 'name' => 'Bob Johnson', 'email' => 'bob@example.com', 'orders_count' => 1]
            ]
        ];

        echo "=== ДЕМОНСТРАЦИЯ ШАБЛОННОГО МЕТОДА ===\n\n";

        foreach (ReportFactory::getAvailableTypes() as $type) {
            echo "--- {$type} Report ---\n";
            $report = ReportFactory::createReport($type);
            echo $report->generateReport($sampleData);
            echo "\n" . str_repeat("=", 50) . "\n\n";
        }
    }
}



