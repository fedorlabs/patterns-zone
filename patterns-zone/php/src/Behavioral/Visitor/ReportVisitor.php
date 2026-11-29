<?php

namespace PatternsZone\Behavioral\Visitor;

/**
 * Visitor Pattern - Report Visitor
 *
 * Позволяет добавлять новые операции к объектам без изменения их классов.
 * Полезно для генерации различных отчетов по структуре данных.
 */

// Интерфейс элемента, который может принимать посетителей
interface ElementInterface
{
    public function accept(VisitorInterface $visitor): void;
}

// Интерфейс посетителя
interface VisitorInterface
{
    public function visitBook(Book $book): string;
    public function visitElectronics(Electronics $electronics): string;
    public function visitClothing(Clothing $clothing): string;
    public function visitOrder(Order $order): string;
}

// Базовый класс продукта
abstract class Product implements ElementInterface
{
    protected string $name;
    protected float $price;
    protected string $description;
    protected string $sku;
    protected int $stock;

    public function __construct(string $name, float $price, string $description, string $sku = '')
    {
        $this->name = $name;
        $this->price = $price;
        $this->description = $description;
        $this->sku = $sku ?: $this->generateSku();
        $this->stock = 0;
    }

    public function accept(VisitorInterface $visitor): void
    {
        // Будет переопределено в подклассах
    }

    public function getName(): string
    {
        return $this->name;
    }
    public function getPrice(): float
    {
        return $this->price;
    }
    public function getDescription(): string
    {
        return $this->description;
    }
    public function getSku(): string
    {
        return $this->sku;
    }
    public function getStock(): int
    {
        return $this->stock;
    }
    public function setStock(int $stock): void
    {
        $this->stock = $stock;
    }
    public function isInStock(): bool
    {
        return $this->stock > 0;
    }

    private function generateSku(): string
    {
        return strtoupper(substr(md5($this->name . time()), 0, 8));
    }
}

// Конкретные классы продуктов
class Book extends Product
{
    private string $author;
    private string $isbn;
    private int $pages;

    public function __construct(string $name, float $price, string $description, string $author, string $isbn, int $pages)
    {
        parent::__construct($name, $price, $description);
        $this->author = $author;
        $this->isbn = $isbn;
        $this->pages = $pages;
    }

    public function accept(VisitorInterface $visitor): void
    {
        $visitor->visitBook($this);
    }

    public function getAuthor(): string
    {
        return $this->author;
    }
    public function getIsbn(): string
    {
        return $this->isbn;
    }
    public function getPages(): int
    {
        return $this->pages;
    }
}

class Electronics extends Product
{
    private string $brand;
    private string $model;
    private int $warranty;

    public function __construct(string $name, float $price, string $description, string $brand, string $model, int $warranty)
    {
        parent::__construct($name, $price, $description);
        $this->brand = $brand;
        $this->model = $model;
        $this->warranty = $warranty;
    }

    public function accept(VisitorInterface $visitor): void
    {
        $visitor->visitElectronics($this);
    }

    public function getBrand(): string
    {
        return $this->brand;
    }
    public function getModel(): string
    {
        return $this->model;
    }
    public function getWarranty(): int
    {
        return $this->warranty;
    }
}

class Clothing extends Product
{
    private string $size;
    private string $color;
    private string $material;

    public function __construct(string $name, float $price, string $description, string $size, string $color, string $material)
    {
        parent::__construct($name, $price, $description);
        $this->size = $size;
        $this->color = $color;
        $this->material = $material;
    }

    public function accept(VisitorInterface $visitor): void
    {
        $visitor->visitClothing($this);
    }

    public function getSize(): string
    {
        return $this->size;
    }
    public function getColor(): string
    {
        return $this->color;
    }
    public function getMaterial(): string
    {
        return $this->material;
    }
}

// Заказ
class Order implements ElementInterface
{
    private string $id;
    private string $customerName;
    private array $items;
    private float $total;
    private \DateTime $createdAt;

    public function __construct(string $id, string $customerName)
    {
        $this->id = $id;
        $this->customerName = $customerName;
        $this->items = [];
        $this->total = 0;
        $this->createdAt = new \DateTime();
    }

    public function accept(VisitorInterface $visitor): void
    {
        $visitor->visitOrder($this);
    }

    public function addItem(Product $product, int $quantity): void
    {
        $this->items[] = [
            'product' => $product,
            'quantity' => $quantity,
            'total' => $product->getPrice() * $quantity,
        ];
        $this->total += $product->getPrice() * $quantity;
    }

    public function getId(): string
    {
        return $this->id;
    }
    public function getCustomerName(): string
    {
        return $this->customerName;
    }
    public function getItems(): array
    {
        return $this->items;
    }
    public function getTotal(): float
    {
        return $this->total;
    }
    public function getCreatedAt(): \DateTime
    {
        return $this->createdAt;
    }
}

// Конкретные посетители
class InventoryReportVisitor implements VisitorInterface
{
    private array $report = [];

    public function visitBook(Book $book): string
    {
        $info = "Book: {$book->getName()} | Author: {$book->getAuthor()} | ISBN: {$book->getIsbn()} | Pages: {$book->getPages()} | Stock: {$book->getStock()}";
        $this->report[] = $info;

        return $info;
    }

    public function visitElectronics(Electronics $electronics): string
    {
        $info = "Electronics: {$electronics->getName()} | Brand: {$electronics->getBrand()} | Model: {$electronics->getModel()} | Warranty: {$electronics->getWarranty()} months | Stock: {$electronics->getStock()}";
        $this->report[] = $info;

        return $info;
    }

    public function visitClothing(Clothing $clothing): string
    {
        $info = "Clothing: {$clothing->getName()} | Size: {$clothing->getSize()} | Color: {$clothing->getColor()} | Material: {$clothing->getMaterial()} | Stock: {$clothing->getStock()}";
        $this->report[] = $info;

        return $info;
    }

    public function visitOrder(Order $order): string
    {
        $info = "Order: {$order->getId()} | Customer: {$order->getCustomerName()} | Items: " . count($order->getItems()) . " | Total: {$order->getTotal()}€";
        $this->report[] = $info;

        return $info;
    }

    public function getReport(): array
    {
        return $this->report;
    }

    public function clearReport(): void
    {
        $this->report = [];
    }
}

class PriceReportVisitor implements VisitorInterface
{
    private array $report = [];
    private float $totalValue = 0;

    public function visitBook(Book $book): string
    {
        $value = $book->getPrice() * $book->getStock();
        $this->totalValue += $value;
        $info = "Book: {$book->getName()} | Price: {$book->getPrice()}€ | Stock Value: {$value}€";
        $this->report[] = $info;

        return $info;
    }

    public function visitElectronics(Electronics $electronics): string
    {
        $value = $electronics->getPrice() * $electronics->getStock();
        $this->totalValue += $value;
        $info = "Electronics: {$electronics->getName()} | Price: {$electronics->getPrice()}€ | Stock Value: {$value}€";
        $this->report[] = $info;

        return $info;
    }

    public function visitClothing(Clothing $clothing): string
    {
        $value = $clothing->getPrice() * $clothing->getStock();
        $this->totalValue += $value;
        $info = "Clothing: {$clothing->getName()} | Price: {$clothing->getPrice()}€ | Stock Value: {$value}€";
        $this->report[] = $info;

        return $info;
    }

    public function visitOrder(Order $order): string
    {
        $info = "Order: {$order->getId()} | Total: {$order->getTotal()}€";
        $this->report[] = $info;

        return $info;
    }

    public function getReport(): array
    {
        return $this->report;
    }

    public function getTotalValue(): float
    {
        return $this->totalValue;
    }

    public function clearReport(): void
    {
        $this->report = [];
        $this->totalValue = 0;
    }
}

class JSONReportVisitor implements VisitorInterface
{
    private array $report = [];

    public function visitBook(Book $book): string
    {
        $data = [
            'type' => 'book',
            'name' => $book->getName(),
            'price' => $book->getPrice(),
            'author' => $book->getAuthor(),
            'isbn' => $book->getIsbn(),
            'pages' => $book->getPages(),
            'stock' => $book->getStock(),
        ];
        $this->report[] = $data;

        return json_encode($data);
    }

    public function visitElectronics(Electronics $electronics): string
    {
        $data = [
            'type' => 'electronics',
            'name' => $electronics->getName(),
            'price' => $electronics->getPrice(),
            'brand' => $electronics->getBrand(),
            'model' => $electronics->getModel(),
            'warranty' => $electronics->getWarranty(),
            'stock' => $electronics->getStock(),
        ];
        $this->report[] = $data;

        return json_encode($data);
    }

    public function visitClothing(Clothing $clothing): string
    {
        $data = [
            'type' => 'clothing',
            'name' => $clothing->getName(),
            'price' => $clothing->getPrice(),
            'size' => $clothing->getSize(),
            'color' => $clothing->getColor(),
            'material' => $clothing->getMaterial(),
            'stock' => $clothing->getStock(),
        ];
        $this->report[] = $data;

        return json_encode($data);
    }

    public function visitOrder(Order $order): string
    {
        $data = [
            'type' => 'order',
            'id' => $order->getId(),
            'customer' => $order->getCustomerName(),
            'items_count' => count($order->getItems()),
            'total' => $order->getTotal(),
            'created_at' => $order->getCreatedAt()->format('Y-m-d H:i:s'),
        ];
        $this->report[] = $data;

        return json_encode($data);
    }

    public function getReport(): array
    {
        return $this->report;
    }

    public function getJSONReport(): string
    {
        return json_encode($this->report, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    }

    public function clearReport(): void
    {
        $this->report = [];
    }
}

// Менеджер для работы с посетителями
class ReportManager
{
    private array $elements = [];

    public function addElement(ElementInterface $element): void
    {
        $this->elements[] = $element;
    }

    public function generateReport(VisitorInterface $visitor): array
    {
        $visitor->clearReport();

        foreach ($this->elements as $element) {
            $element->accept($visitor);
        }

        return $visitor->getReport();
    }

    public function getElements(): array
    {
        return $this->elements;
    }

    public function clearElements(): void
    {
        $this->elements = [];
    }
}

// Демонстрационный класс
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
