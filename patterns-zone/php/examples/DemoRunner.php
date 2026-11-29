<?php

declare(strict_types=1);

require_once __DIR__ . '/../vendor/autoload.php';

use PatternsZone\Behavioral\ChainOfResponsibility\ValidationDemo;
use PatternsZone\Behavioral\Command\AddItemCommand;
use PatternsZone\Behavioral\Command\CreateOrderCommand;
use PatternsZone\Behavioral\Command\OrderInvoker;
use PatternsZone\Behavioral\Command\OrderSystem;
use PatternsZone\Behavioral\Interpreter\SearchInterpreterDemo;
use PatternsZone\Behavioral\Iterator\ProductIteratorDemo;
use PatternsZone\Behavioral\Mediator\ChatDemo;
use PatternsZone\Behavioral\Memento\OrderMementoDemo;
use PatternsZone\Behavioral\Observer\EmailNotificationObserver;
use PatternsZone\Behavioral\Observer\InventoryObserver;
use PatternsZone\Behavioral\Observer\Order;
use PatternsZone\Behavioral\State\OrderManager;
use PatternsZone\Behavioral\Strategy\PricingDemo;
use PatternsZone\Behavioral\TemplateMethod\ReportDemo;
use PatternsZone\Behavioral\Visitor\VisitorDemo;
use PatternsZone\Creational\AbstractFactory\PaymentGatewayFactory;
use PatternsZone\Creational\Builder\OrderBuilder;
use PatternsZone\Creational\Factory\ProductFactory;
use PatternsZone\Creational\Prototype\UserProfile;
use PatternsZone\Creational\Singleton\DatabaseConnection;
use PatternsZone\Structural\Adapter\EmailServiceFactory;
use PatternsZone\Structural\Bridge\NotificationFactory;
use PatternsZone\Structural\Composite\MenuFactory;
use PatternsZone\Structural\Decorator\DecoratedProductFactory;
use PatternsZone\Structural\Facade\ECommerceFacade;
use PatternsZone\Structural\Flyweight\ProductCatalog;
use PatternsZone\Structural\Proxy\LoggingProductProxy;

/**
 * Главный класс для демонстрации всех паттернов проектирования.
 */
class DemoRunner
{
    public function runAllDemos(): void
    {
        echo "🚀 ДЕМОНСТРАЦИЯ ВСЕХ ПАТТЕРНОВ ПРОЕКТИРОВАНИЯ В PHP\n";
        echo '=' . str_repeat('=', 60) . "\n\n";

        $this->runCreationalPatterns();
        $this->runStructuralPatterns();
        $this->runBehavioralPatterns();
        $this->runIntegratedExample();
    }

    private function runCreationalPatterns(): void
    {
        echo "📦 CREATIONAL PATTERNS (Порождающие паттерны)\n";
        echo str_repeat('-', 50) . "\n\n";

        $this->demonstrateSingleton();
        $this->demonstrateFactory();
        $this->demonstrateBuilder();
        $this->demonstratePrototype();
        $this->demonstrateAbstractFactory();

        echo "\n" . str_repeat('=', 60) . "\n\n";
    }

    private function runStructuralPatterns(): void
    {
        echo "🏗️  STRUCTURAL PATTERNS (Структурные паттерны)\n";
        echo str_repeat('-', 50) . "\n\n";

        $this->demonstrateAdapter();
        $this->demonstrateBridge();
        $this->demonstrateComposite();
        $this->demonstrateDecorator();
        $this->demonstrateFacade();
        $this->demonstrateFlyweight();
        $this->demonstrateProxy();

        echo "\n" . str_repeat('=', 60) . "\n\n";
    }

    private function runBehavioralPatterns(): void
    {
        echo "🎭 BEHAVIORAL PATTERNS (Поведенческие паттерны)\n";
        echo str_repeat('-', 50) . "\n\n";

        $this->demonstrateObserver();
        $this->demonstrateStrategy();
        $this->demonstrateCommand();
        $this->demonstrateState();
        $this->demonstrateTemplateMethod();
        $this->demonstrateChainOfResponsibility();
        $this->demonstrateIterator();
        $this->demonstrateMediator();
        $this->demonstrateMemento();
        $this->demonstrateVisitor();
        $this->demonstrateInterpreter();

        echo "\n" . str_repeat('=', 60) . "\n\n";
    }

    private function demonstrateSingleton(): void
    {
        echo "1️⃣  SINGLETON PATTERN\n";
        echo "Обеспечивает единственный экземпляр класса\n\n";

        $db1 = DatabaseConnection::getInstance();
        $db2 = DatabaseConnection::getInstance();

        echo "Создаем два подключения к БД:\n";
        echo 'db1 === db2: ' . ($db1 === $db2 ? 'true' : 'false') . " (один и тот же объект)\n";
        echo 'ID db1: ' . spl_object_id($db1) . "\n";
        echo 'ID db2: ' . spl_object_id($db2) . "\n\n";
    }

    private function demonstrateFactory(): void
    {
        echo "2️⃣  FACTORY PATTERN\n";
        echo "Создает объекты без указания их конкретных классов\n\n";

        $book = ProductFactory::createProduct('book', [
            'name' => 'PHP Design Patterns',
            'price' => 29.99,
            'description' => 'Complete guide to design patterns',
            'author' => 'John Doe',
            'isbn' => '978-1234567890',
            'pages' => 350,
        ]);

        $laptop = ProductFactory::createProduct('electronics', [
            'name' => 'MacBook Pro',
            'price' => 1999.99,
            'description' => 'Professional laptop',
            'brand' => 'Apple',
            'model' => 'M2 Pro',
            'warranty' => 24,
        ]);

        echo "Созданные продукты:\n";
        echo "- {$book->getName()} ({$book->getType()}) - {$book->getPrice()}€\n";
        echo "- {$laptop->getName()} ({$laptop->getType()}) - {$laptop->getPrice()}€\n\n";
    }

    private function demonstrateBuilder(): void
    {
        echo "3️⃣  BUILDER PATTERN\n";
        echo "Пошаговое создание сложных объектов\n\n";

        $order = (new OrderBuilder())
            ->setCustomer('John Doe', 'john@example.com', '+1234567890')
            ->addProduct(ProductFactory::createProduct('book', [
                'name' => 'PHP Guide',
                'price' => 29.99,
                'description' => 'PHP programming guide',
                'author' => 'Jane Smith',
                'isbn' => '978-0987654321',
                'pages' => 400,
            ]), 2)
            ->setShippingAddress('123 Main St', 'New York', '10001', 'USA')
            ->setPaymentMethod('stripe', ['card' => '****1234'])
            ->setShippingMethod('express', 15.99)
            ->build();

        echo "Создан заказ:\n";
        echo "- ID: {$order->getId()}\n";
        echo "- Клиент: {$order->getCustomer()['name']}\n";
        echo '- Товаров: ' . count($order->getProducts()) . "\n";
        echo "- Итого: {$order->getTotal()}€\n\n";
    }

    private function demonstratePrototype(): void
    {
        echo "4️⃣  PROTOTYPE PATTERN\n";
        echo "Создание объектов путем клонирования\n\n";

        $originalProfile = new UserProfile('admin', 'admin@example.com');
        $originalProfile->setPreferences(['theme' => 'dark', 'language' => 'en']);
        $originalProfile->setPermissions(['read', 'write', 'admin']);

        $clonedProfile = $originalProfile->clone();
        $clonedProfile->updateUsername('user1');
        $clonedProfile->updateEmail('user1@example.com');

        echo "Оригинальный профиль: {$originalProfile->getUsername()}\n";
        echo "Клонированный профиль: {$clonedProfile->getUsername()}\n";
        echo "ID оригинального: {$originalProfile->getId()}\n";
        echo "ID клонированного: {$clonedProfile->getId()}\n\n";
    }

    private function demonstrateAbstractFactory(): void
    {
        echo "5️⃣  ABSTRACT FACTORY PATTERN\n";
        echo "Создание семейств связанных объектов\n\n";

        $stripeFactory = PaymentGatewayFactory::createFactory('stripe');
        $stripeGateway = $stripeFactory->createGateway();
        $stripeValidator = $stripeFactory->createValidator();
        $stripeLogger = $stripeFactory->createLogger();

        $result = $stripeGateway->processPayment(99.99, ['card_number' => '4111111111111111']);

        echo "Stripe платеж:\n";
        echo "- Gateway: {$stripeGateway->getGatewayName()}\n";
        echo "- Transaction ID: {$result->getTransactionId()}\n";
        echo '- Success: ' . ($result->isSuccess() ? 'Yes' : 'No') . "\n";
        echo "- Log format: {$stripeLogger->getLogFormat()}\n\n";
    }

    private function demonstrateAdapter(): void
    {
        echo "1️⃣  ADAPTER PATTERN\n";
        echo "Адаптация интерфейсов для совместной работы\n\n";

        $sendGridAdapter = EmailServiceFactory::createAdapter('sendgrid');
        $mailgunAdapter = EmailServiceFactory::createAdapter('mailgun');

        echo "Отправка email через SendGrid:\n";
        $sendGridAdapter->sendEmail('user@example.com', 'Test Subject', 'Test message');

        echo "Отправка email через Mailgun:\n";
        $mailgunAdapter->sendEmail('user@example.com', 'Test Subject', 'Test message');
        echo "\n";
    }

    private function demonstrateBridge(): void
    {
        echo "2️⃣  BRIDGE PATTERN\n";
        echo "Разделение абстракции и реализации\n\n";

        $emailChannel = NotificationFactory::createChannel('email');
        $smsChannel = NotificationFactory::createChannel('sms');

        $orderNotification = NotificationFactory::createNotification('order', $emailChannel);
        $paymentNotification = NotificationFactory::createNotification('payment', $smsChannel);

        $orderNotification->send('customer@example.com', 'Your order has been confirmed');
        $paymentNotification->send('+1234567890', 'Payment processed successfully');
        echo "\n";
    }

    private function demonstrateComposite(): void
    {
        echo "3️⃣  COMPOSITE PATTERN\n";
        echo "Композиция объектов в древовидные структуры\n\n";

        $mainMenu = MenuFactory::createMainMenu();
        echo "Сгенерированное меню:\n";
        echo $mainMenu->render() . "\n";
    }

    private function demonstrateDecorator(): void
    {
        echo "4️⃣  DECORATOR PATTERN\n";
        echo "Динамическое добавление функциональности\n\n";

        $baseProduct = ProductFactory::createProduct('electronics', [
            'name' => 'iPhone',
            'price' => 999.99,
            'description' => 'Latest smartphone',
            'brand' => 'Apple',
            'model' => '15 Pro',
            'warranty' => 12,
        ]);

        $discountedProduct = DecoratedProductFactory::createDiscountedProduct($baseProduct, 15);
        $fastShippingProduct = DecoratedProductFactory::createFastShippingProduct($discountedProduct, 9.99);

        echo "Базовый продукт: {$baseProduct->getName()} - {$baseProduct->getPrice()}€\n";
        echo "Со скидкой: {$discountedProduct->getName()} - {$discountedProduct->getPrice()}€\n";
        echo "С быстрой доставкой: {$fastShippingProduct->getDescription()}\n\n";
    }

    private function demonstrateFacade(): void
    {
        echo "5️⃣  FACADE PATTERN\n";
        echo "Упрощенный интерфейс для сложной подсистемы\n\n";

        $facade = new ECommerceFacade();

        // Добавляем товары в корзину
        $facade->addToCart('book', [
            'name' => 'PHP Guide',
            'price' => 29.99,
            'description' => 'Programming guide',
        ], 2);

        $facade->addToCart('electronics', [
            'name' => 'Laptop',
            'price' => 999.99,
            'description' => 'Professional laptop',
        ], 1);

        $cart = $facade->getCart();
        echo "Корзина содержит {$cart['item_count']} позиций на сумму {$cart['total']}€\n\n";
    }

    private function demonstrateFlyweight(): void
    {
        echo "6️⃣  FLYWEIGHT PATTERN\n";
        echo "Экономия памяти через разделение общих данных\n\n";

        $catalog = new ProductCatalog();

        // Добавляем много товаров с похожими характеристиками
        for ($i = 1; $i <= 5; $i++) {
            $catalog->addProduct(
                "T-Shirt {$i}",
                19.99 + $i,
                "TSH{$i}",
                10 + $i,
                'Black',
                'M',
                'clothing',
                'Nike',
                'Cotton',
                ['weight' => '150g'],
            );
        }

        echo 'Создано товаров: ' . count($catalog->getAllProducts()) . "\n";
        echo 'Использовано Flyweight объектов: ' . $catalog->getFlyweightCount() . "\n\n";
    }

    private function demonstrateProxy(): void
    {
        echo "7️⃣  PROXY PATTERN\n";
        echo "Контроль доступа к объектам\n\n";

        $proxy = new LoggingProductProxy('BOOK001');

        echo "Получаем информацию о продукте:\n";
        echo "Название: {$proxy->getName()}\n";
        echo "Цена: {$proxy->getPrice()}€\n";
        echo "Описание: {$proxy->getDescription()}\n";

        $log = $proxy->getAccessLog();
        echo 'Количество обращений: ' . count($log) . "\n\n";
    }

    private function demonstrateObserver(): void
    {
        echo "1️⃣  OBSERVER PATTERN\n";
        echo "Уведомления об изменениях состояния\n\n";

        $order = new Order('ORD-001');

        $emailObserver = new EmailNotificationObserver();
        $inventoryObserver = new InventoryObserver();

        $order->attach($emailObserver);
        $order->attach($inventoryObserver);

        $order->addItem('Laptop', 999.99, 1);
        $order->confirm();
        echo "\n";
    }

    private function demonstrateStrategy(): void
    {
        echo "2️⃣  STRATEGY PATTERN\n";
        echo "Выбор алгоритма во время выполнения\n\n";

        $pricingDemo = new PricingDemo();
        $pricingDemo->demonstratePricing(100.0);
        echo "\n";
    }

    private function demonstrateCommand(): void
    {
        echo "3️⃣  COMMAND PATTERN\n";
        echo "Инкапсуляция запросов как объектов\n\n";

        $orderSystem = new OrderSystem();
        $invoker = new OrderInvoker();

        $createOrderCmd = new CreateOrderCommand($orderSystem, 'ORD-001', 'John Doe');
        $addItemCmd = new AddItemCommand($orderSystem, 'ORD-001', 'Laptop', 1, 999.99);

        $invoker->executeCommand($createOrderCmd);
        $invoker->executeCommand($addItemCmd);
        echo "\n";
    }

    private function demonstrateState(): void
    {
        echo "4️⃣  STATE PATTERN\n";
        echo "Изменение поведения в зависимости от состояния\n\n";

        $orderManager = new OrderManager();
        $order = $orderManager->createOrder('John Doe', 99.99);

        echo "Начальное состояние: {$order->getStateName()}\n";
        $order->processOrder();
        echo "После обработки: {$order->getStateName()}\n";
        $order->shipOrder();
        echo "После отправки: {$order->getStateName()}\n\n";
    }

    private function demonstrateTemplateMethod(): void
    {
        echo "5️⃣  TEMPLATE METHOD PATTERN\n";
        echo "Определение скелета алгоритма\n\n";

        $reportDemo = new ReportDemo();
        $reportDemo->demonstrateReports();
        echo "\n";
    }

    private function demonstrateChainOfResponsibility(): void
    {
        echo "6️⃣  CHAIN OF RESPONSIBILITY PATTERN\n";
        echo "Передача запросов по цепочке обработчиков\n\n";

        $validationDemo = new ValidationDemo();
        $validationDemo->demonstrateValidation();
        echo "\n";
    }

    private function demonstrateIterator(): void
    {
        echo "7️⃣  ITERATOR PATTERN\n";
        echo "Последовательный доступ к элементам коллекции\n\n";

        $iteratorDemo = new ProductIteratorDemo();
        $iteratorDemo->demonstrateIterators();
        echo "\n";
    }

    private function demonstrateMediator(): void
    {
        echo "8️⃣  MEDIATOR PATTERN\n";
        echo "Централизованное взаимодействие объектов\n\n";

        $chatDemo = new ChatDemo();
        $chatDemo->demonstrateChat();
        echo "\n";
    }

    private function demonstrateMemento(): void
    {
        echo "9️⃣  MEMENTO PATTERN\n";
        echo "Сохранение и восстановление состояния\n\n";

        $mementoDemo = new OrderMementoDemo();
        $mementoDemo->demonstrateMemento();
        echo "\n";
    }

    private function demonstrateVisitor(): void
    {
        echo "🔟 VISITOR PATTERN\n";
        echo "Добавление операций без изменения классов\n\n";

        $visitorDemo = new VisitorDemo();
        $visitorDemo->demonstrateVisitor();
        echo "\n";
    }

    private function demonstrateInterpreter(): void
    {
        echo "1️⃣1️⃣  INTERPRETER PATTERN\n";
        echo "Интерпретация поискового языка для каталога\n\n";

        $interpreterDemo = new SearchInterpreterDemo();
        $interpreterDemo->demonstrateInterpreter();
        echo "\n";
    }

    private function runIntegratedExample(): void
    {
        echo "🎯 ИНТЕГРИРОВАННЫЙ ПРИМЕР: ИНТЕРНЕТ-МАГАЗИН\n";
        echo str_repeat('-', 50) . "\n\n";

        echo "Демонстрируем работу всех паттернов в контексте интернет-магазина:\n\n";

        // 1. Singleton - подключение к БД
        echo "1. Подключение к базе данных (Singleton)\n";
        $db = DatabaseConnection::getInstance();
        echo "   ✓ Единственное подключение к БД создано\n\n";

        // 2. Factory - создание продуктов
        echo "2. Создание продуктов (Factory)\n";
        $product = ProductFactory::createProduct('book', [
            'name' => 'PHP Design Patterns',
            'price' => 29.99,
            'description' => 'Complete guide',
            'author' => 'John Doe',
            'isbn' => '978-1234567890',
            'pages' => 350,
        ]);
        echo "   ✓ Продукт '{$product->getName()}' создан\n\n";

        // 3. Builder - создание заказа
        echo "3. Создание заказа (Builder)\n";
        $order = (new OrderBuilder())
            ->setCustomer('John Doe', 'john@example.com', '+1234567890')
            ->addProduct($product, 1)
            ->setShippingAddress('123 Main St', 'New York', '10001', 'USA')
            ->setPaymentMethod('stripe')
            ->build();
        echo "   ✓ Заказ {$order->getId()} создан на сумму {$order->getTotal()}€\n\n";

        // 4. Observer - уведомления
        echo "4. Система уведомлений (Observer)\n";
        $orderWithObserver = new Order('ORD-002');
        $orderWithObserver->attach(new EmailNotificationObserver());
        $orderWithObserver->addItem('Laptop', 999.99, 1);
        $orderWithObserver->confirm();
        echo "   ✓ Уведомления отправлены\n\n";

        // 5. Strategy - ценообразование
        echo "5. Стратегия ценообразования (Strategy)\n";
        $pricingContext = new PatternsZone\Behavioral\Strategy\PricingContext(
            new PatternsZone\Behavioral\Strategy\LoyaltyDiscountStrategy(10),
        );
        $finalPrice = $pricingContext->calculatePrice(100.0);
        echo "   ✓ Цена со скидкой: {$finalPrice}€\n\n";

        // 6. Facade - упрощенный интерфейс
        echo "6. Упрощенный интерфейс магазина (Facade)\n";
        $facade = new ECommerceFacade();
        $facade->addToCart('book', [
            'name' => 'Test Book',
            'price' => 19.99,
            'description' => 'Test description',
        ]);
        $cart = $facade->getCart();
        echo "   ✓ Товар добавлен в корзину, итого: {$cart['total']}€\n\n";

        echo "🎉 Все паттерны успешно продемонстрированы в контексте интернет-магазина!\n";
    }
}

// Запуск демонстрации
if (PHP_SAPI === 'cli') {
    $demo = new DemoRunner();
    $demo->runAllDemos();
} else {
    echo "Этот скрипт предназначен для запуска из командной строки.\n";
    echo "Используйте: php examples/DemoRunner.php\n";
}
