<?php

declare(strict_types=1);

namespace PatternsZone\Behavioral\TemplateMethod;

/**
 * Template Method Pattern - Report Template.
 *
 * Defines the skeleton of an algorithm in the base class, letting subclasses
 * override individual steps without changing the structure.
 *
 * @phpstan-type ReportOrder array{id: string, customer: string, total: float, status: string}
 * @phpstan-type ReportProduct array{name: string, price: float, stock: int, category: string}
 * @phpstan-type ReportCustomer array{id: string, name: string, email: string, orders_count: int}
 * @phpstan-type ReportData array{orders?: array<ReportOrder>, products?: array<ReportProduct>, customers?: array<ReportCustomer>}
 */

// Abstract class with the template method
abstract class ReportTemplate
{
    // Template method - defines the algorithm structure
    /**
     * @phpstan-param ReportData $data
     */
    final public function generateReport(array $data): string
    {
        $report = $this->createHeader();
        $report .= $this->createTitle();
        $report .= $this->createBody($data);
        $report .= $this->createFooter();

        return $report;
    }

    // Abstract methods that subclasses must implement
    abstract protected function createHeader(): string;

    abstract protected function createTitle(): string;

    /**
     * @phpstan-param ReportData $data
     */
    abstract protected function createBody(array $data): string;

    abstract protected function createFooter(): string;

    // Hook methods (may be overridden, but not required)
    protected function addTimestamp(): bool
    {
        return true;
    }

    protected function addPageNumbers(): bool
    {
        return false;
    }

    // Common methods
    protected function formatDate(\DateTime $date): string
    {
        return $date->format('Y-m-d H:i:s');
    }

    protected function formatCurrency(float $amount): string
    {
        return number_format($amount, 2) . '€';
    }
}

// Concrete implementation - HTML report
/**
 * @phpstan-import-type ReportData from ReportTemplate
 * @phpstan-import-type ReportOrder from ReportTemplate
 * @phpstan-import-type ReportProduct from ReportTemplate
 * @phpstan-import-type ReportCustomer from ReportTemplate
 */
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
            $title .= '<p>Generated on: ' . $this->formatDate(new \DateTime()) . "</p>\n";
        }

        return $title;
    }

    /**
     * @phpstan-param ReportData $data
     */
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

    /**
     * @phpstan-param array<ReportOrder> $orders
     */
    private function createOrdersSection(array $orders): string
    {
        $html = "<h2>Orders Summary</h2>\n";
        $html .= "<table border='1'>\n";
        $html .= "<tr><th>Order ID</th><th>Customer</th><th>Total</th><th>Status</th></tr>\n";

        foreach ($orders as $order) {
            $html .= \sprintf(
                "<tr><td>%s</td><td>%s</td><td>%s</td><td>%s</td></tr>\n",
                $order['id'],
                $order['customer'],
                $this->formatCurrency($order['total']),
                $order['status'],
            );
        }

        $html .= "</table>\n";

        return $html;
    }

    /**
     * @phpstan-param array<ReportProduct> $products
     */
    private function createProductsSection(array $products): string
    {
        $html = "<h2>Products Summary</h2>\n";
        $html .= "<table border='1'>\n";
        $html .= "<tr><th>Product</th><th>Price</th><th>Stock</th><th>Category</th></tr>\n";

        foreach ($products as $product) {
            $html .= \sprintf(
                "<tr><td>%s</td><td>%s</td><td>%d</td><td>%s</td></tr>\n",
                $product['name'],
                $this->formatCurrency($product['price']),
                $product['stock'],
                $product['category'],
            );
        }

        $html .= "</table>\n";

        return $html;
    }

    /**
     * @phpstan-param array<ReportCustomer> $customers
     */
    private function createCustomersSection(array $customers): string
    {
        $html = "<h2>Customers Summary</h2>\n";
        $html .= "<table border='1'>\n";
        $html .= "<tr><th>Customer ID</th><th>Name</th><th>Email</th><th>Orders Count</th></tr>\n";

        foreach ($customers as $customer) {
            $html .= \sprintf(
                "<tr><td>%s</td><td>%s</td><td>%s</td><td>%d</td></tr>\n",
                $customer['id'],
                $customer['name'],
                $customer['email'],
                $customer['orders_count'],
            );
        }

        $html .= "</table>\n";

        return $html;
    }
}

// Concrete implementation - JSON report
/**
 * @phpstan-import-type ReportData from ReportTemplate
 */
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

    /**
     * @phpstan-param ReportData $data
     */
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

// Concrete implementation - CSV report
/**
 * @phpstan-import-type ReportData from ReportTemplate
 * @phpstan-import-type ReportOrder from ReportTemplate
 * @phpstan-import-type ReportProduct from ReportTemplate
 * @phpstan-import-type ReportCustomer from ReportTemplate
 */
class CSVReport extends ReportTemplate
{
    protected function createHeader(): string
    {
        return '';
    }

    protected function createTitle(): string
    {
        $title = "E-commerce Report\n";

        if ($this->addTimestamp()) {
            $title .= 'Generated on: ' . $this->formatDate(new \DateTime()) . "\n";
        }

        $title .= "\n";

        return $title;
    }

    /**
     * @phpstan-param ReportData $data
     */
    protected function createBody(array $data): string
    {
        $body = '';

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

    /**
     * @phpstan-param array<ReportOrder> $orders
     */
    private function createOrdersCSV(array $orders): string
    {
        $csv = "Orders Summary\n";
        $csv .= "Order ID,Customer,Total,Status\n";

        foreach ($orders as $order) {
            $csv .= \sprintf(
                "%s,%s,%s,%s\n",
                $order['id'],
                $order['customer'],
                $this->formatCurrency($order['total']),
                $order['status'],
            );
        }

        $csv .= "\n";

        return $csv;
    }

    /**
     * @phpstan-param array<ReportProduct> $products
     */
    private function createProductsCSV(array $products): string
    {
        $csv = "Products Summary\n";
        $csv .= "Product,Price,Stock,Category\n";

        foreach ($products as $product) {
            $csv .= \sprintf(
                "%s,%s,%d,%s\n",
                $product['name'],
                $this->formatCurrency($product['price']),
                $product['stock'],
                $product['category'],
            );
        }

        $csv .= "\n";

        return $csv;
    }

    /**
     * @phpstan-param array<ReportCustomer> $customers
     */
    private function createCustomersCSV(array $customers): string
    {
        $csv = "Customers Summary\n";
        $csv .= "Customer ID,Name,Email,Orders Count\n";

        foreach ($customers as $customer) {
            $csv .= \sprintf(
                "%s,%s,%s,%d\n",
                $customer['id'],
                $customer['name'],
                $customer['email'],
                $customer['orders_count'],
            );
        }

        $csv .= "\n";

        return $csv;
    }
}

// Report factory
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

    /**
     * @return array<string>
     */
    public static function getAvailableTypes(): array
    {
        return ['html', 'json', 'csv'];
    }
}

// Demo class
