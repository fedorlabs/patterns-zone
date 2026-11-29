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
 * Main class demonstrating all design patterns.
 */
class DemoRunner
{
    public function runAllDemos(): void
    {
        echo "🚀 DEMONSTRATION OF ALL DESIGN PATTERNS IN PHP\n";
        echo '=' . str_repeat('=', 60) . "\n\n";

        $this->runCreationalPatterns();
        $this->runStructuralPatterns();
        $this->runBehavioralPatterns();
        $this->runIntegratedExample();
    }

    /**
     * Runs the demo of a single pattern and returns the captured console output.
     * Used by the web interface (public/index.php).
     *
     * @return string|null captured output, or null for an unknown pattern key
     */
    public function runPatternDemo(string $pattern): ?string
    {
        $method = 'demonstrate' . str_replace(' ', '', ucwords(str_replace('_', ' ', $pattern)));

        if (!method_exists($this, $method)) {
            return null;
        }

        ob_start();
        $this->{$method}();
        $output = ob_get_clean();

        return is_string($output) ? $output : null;
    }

    /**
     * Keys of all patterns available via runPatternDemo().
     *
     * @return array<string>
     */
    public static function getPatternKeys(): array
    {
        return [
            'singleton', 'factory', 'builder', 'prototype', 'abstract_factory',
            'adapter', 'bridge', 'composite', 'decorator', 'facade', 'flyweight', 'proxy',
            'observer', 'strategy', 'command', 'state', 'template_method',
            'chain_of_responsibility', 'iterator', 'mediator', 'memento',
            'visitor', 'interpreter',
        ];
    }

    private function runCreationalPatterns(): void
    {
        echo "📦 CREATIONAL PATTERNS\n";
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
        echo "🏗️  STRUCTURAL PATTERNS\n";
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
        echo "🎭 BEHAVIORAL PATTERNS\n";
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
        echo "Ensures a single instance of a class\n\n";

        $db1 = DatabaseConnection::getInstance();
        $db2 = DatabaseConnection::getInstance();

        echo "Creating two database connections:\n";
        echo 'db1 === db2: ' . ($db1 === $db2 ? 'true' : 'false') . " (same object)\n";
        echo 'ID db1: ' . spl_object_id($db1) . "\n";
        echo 'ID db2: ' . spl_object_id($db2) . "\n\n";
    }

    private function demonstrateFactory(): void
    {
        echo "2️⃣  FACTORY PATTERN\n";
        echo "Creates objects without specifying their concrete classes\n\n";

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

        echo "Created products:\n";
        echo "- {$book->getName()} ({$book->getType()}) - {$book->getPrice()}€\n";
        echo "- {$laptop->getName()} ({$laptop->getType()}) - {$laptop->getPrice()}€\n\n";
    }

    private function demonstrateBuilder(): void
    {
        echo "3️⃣  BUILDER PATTERN\n";
        echo "Step-by-step construction of complex objects\n\n";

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

        echo "Created order:\n";
        echo "- ID: {$order->getId()}\n";
        $customerName = $order->getCustomer()['name'] ?? 'Unknown';
        echo "- Customer: {$customerName}\n";
        echo '- Products: ' . count($order->getProducts()) . "\n";
        echo "- Total: {$order->getTotal()}€\n\n";
    }

    private function demonstratePrototype(): void
    {
        echo "4️⃣  PROTOTYPE PATTERN\n";
        echo "Creating objects by cloning\n\n";

        $originalProfile = new UserProfile('admin', 'admin@example.com');
        $originalProfile->setPreferences(['theme' => 'dark', 'language' => 'en']);
        $originalProfile->setPermissions(['read', 'write', 'admin']);

        $clonedProfile = $originalProfile->clone();
        $clonedProfile->updateUsername('user1');
        $clonedProfile->updateEmail('user1@example.com');

        echo "Original profile: {$originalProfile->getUsername()}\n";
        echo "Cloned profile: {$clonedProfile->getUsername()}\n";
        echo "Original ID: {$originalProfile->getId()}\n";
        echo "Cloned ID: {$clonedProfile->getId()}\n\n";
    }

    private function demonstrateAbstractFactory(): void
    {
        echo "5️⃣  ABSTRACT FACTORY PATTERN\n";
        echo "Creating families of related objects\n\n";

        $stripeFactory = PaymentGatewayFactory::createFactory('stripe');
        $stripeGateway = $stripeFactory->createGateway();
        $stripeValidator = $stripeFactory->createValidator();
        $stripeLogger = $stripeFactory->createLogger();

        $result = $stripeGateway->processPayment(99.99, ['card_number' => '4111111111111111']);

        echo "Stripe payment:\n";
        echo "- Gateway: {$stripeGateway->getGatewayName()}\n";
        echo "- Transaction ID: {$result->getTransactionId()}\n";
        echo '- Success: ' . ($result->isSuccess() ? 'Yes' : 'No') . "\n";
        echo "- Log format: {$stripeLogger->getLogFormat()}\n\n";
    }

    private function demonstrateAdapter(): void
    {
        echo "1️⃣  ADAPTER PATTERN\n";
        echo "Adapting interfaces to work together\n\n";

        $sendGridAdapter = EmailServiceFactory::createAdapter('sendgrid');
        $mailgunAdapter = EmailServiceFactory::createAdapter('mailgun');

        echo "Sending email via SendGrid:\n";
        $sendGridAdapter->sendEmail('user@example.com', 'Test Subject', 'Test message');

        echo "Sending email via Mailgun:\n";
        $mailgunAdapter->sendEmail('user@example.com', 'Test Subject', 'Test message');
        echo "\n";
    }

    private function demonstrateBridge(): void
    {
        echo "2️⃣  BRIDGE PATTERN\n";
        echo "Separating abstraction from implementation\n\n";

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
        echo "Composing objects into tree structures\n\n";

        $mainMenu = MenuFactory::createMainMenu();
        echo "Generated menu:\n";
        echo $mainMenu->render() . "\n";
    }

    private function demonstrateDecorator(): void
    {
        echo "4️⃣  DECORATOR PATTERN\n";
        echo "Adding functionality dynamically\n\n";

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

        echo "Base product: {$baseProduct->getName()} - {$baseProduct->getPrice()}€\n";
        echo "With discount: {$discountedProduct->getName()} - {$discountedProduct->getPrice()}€\n";
        echo "With fast shipping: {$fastShippingProduct->getDescription()}\n\n";
    }

    private function demonstrateFacade(): void
    {
        echo "5️⃣  FACADE PATTERN\n";
        echo "Simplified interface to a complex subsystem\n\n";

        $facade = new ECommerceFacade();

        // Add products to the cart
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
        echo "Cart contains {$cart['item_count']} items, total {$cart['total']}€\n\n";
    }

    private function demonstrateFlyweight(): void
    {
        echo "6️⃣  FLYWEIGHT PATTERN\n";
        echo "Saving memory by sharing common data\n\n";

        $catalog = new ProductCatalog();

        // Add many products with similar attributes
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

        echo 'Products created: ' . count($catalog->getAllProducts()) . "\n";
        echo 'Flyweight objects used: ' . $catalog->getFlyweightCount() . "\n\n";
    }

    private function demonstrateProxy(): void
    {
        echo "7️⃣  PROXY PATTERN\n";
        echo "Controlling access to objects\n\n";

        $proxy = new LoggingProductProxy('BOOK001');

        echo "Getting product information:\n";
        echo "Name: {$proxy->getName()}\n";
        echo "Price: {$proxy->getPrice()}€\n";
        echo "Description: {$proxy->getDescription()}\n";

        $log = $proxy->getAccessLog();
        echo 'Number of accesses: ' . count($log) . "\n\n";
    }

    private function demonstrateObserver(): void
    {
        echo "1️⃣  OBSERVER PATTERN\n";
        echo "Notifications about state changes\n\n";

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
        echo "Selecting an algorithm at runtime\n\n";

        $pricingDemo = new PricingDemo();
        $pricingDemo->demonstratePricing(100.0);
        echo "\n";
    }

    private function demonstrateCommand(): void
    {
        echo "3️⃣  COMMAND PATTERN\n";
        echo "Encapsulating requests as objects\n\n";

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
        echo "Changing behavior depending on state\n\n";

        $orderManager = new OrderManager();
        $order = $orderManager->createOrder('John Doe', 99.99);

        echo "Initial state: {$order->getStateName()}\n";
        $order->processOrder();
        echo "After processing: {$order->getStateName()}\n";
        $order->shipOrder();
        echo "After shipping: {$order->getStateName()}\n\n";
    }

    private function demonstrateTemplateMethod(): void
    {
        echo "5️⃣  TEMPLATE METHOD PATTERN\n";
        echo "Defining the skeleton of an algorithm\n\n";

        $reportDemo = new ReportDemo();
        $reportDemo->demonstrateReports();
        echo "\n";
    }

    private function demonstrateChainOfResponsibility(): void
    {
        echo "6️⃣  CHAIN OF RESPONSIBILITY PATTERN\n";
        echo "Passing requests along a chain of handlers\n\n";

        $validationDemo = new ValidationDemo();
        $validationDemo->demonstrateValidation();
        echo "\n";
    }

    private function demonstrateIterator(): void
    {
        echo "7️⃣  ITERATOR PATTERN\n";
        echo "Sequential access to collection elements\n\n";

        $iteratorDemo = new ProductIteratorDemo();
        $iteratorDemo->demonstrateIterators();
        echo "\n";
    }

    private function demonstrateMediator(): void
    {
        echo "8️⃣  MEDIATOR PATTERN\n";
        echo "Centralized object interaction\n\n";

        $chatDemo = new ChatDemo();
        $chatDemo->demonstrateChat();
        echo "\n";
    }

    private function demonstrateMemento(): void
    {
        echo "9️⃣  MEMENTO PATTERN\n";
        echo "Saving and restoring state\n\n";

        $mementoDemo = new OrderMementoDemo();
        $mementoDemo->demonstrateMemento();
        echo "\n";
    }

    private function demonstrateVisitor(): void
    {
        echo "🔟 VISITOR PATTERN\n";
        echo "Adding operations without changing classes\n\n";

        $visitorDemo = new VisitorDemo();
        $visitorDemo->demonstrateVisitor();
        echo "\n";
    }

    private function demonstrateInterpreter(): void
    {
        echo "1️⃣1️⃣  INTERPRETER PATTERN\n";
        echo "Interpreting a search language for the catalog\n\n";

        $interpreterDemo = new SearchInterpreterDemo();
        $interpreterDemo->demonstrateInterpreter();
        echo "\n";
    }

    private function runIntegratedExample(): void
    {
        echo "🎯 INTEGRATED EXAMPLE: ONLINE STORE\n";
        echo str_repeat('-', 50) . "\n\n";

        echo "Demonstrating all patterns working together in an e-commerce context:\n\n";

        // 1. Singleton - database connection
        echo "1. Database connection (Singleton)\n";
        $db = DatabaseConnection::getInstance();
        echo "   ✓ Single database connection created\n\n";

        // 2. Factory - creating products
        echo "2. Creating products (Factory)\n";
        $product = ProductFactory::createProduct('book', [
            'name' => 'PHP Design Patterns',
            'price' => 29.99,
            'description' => 'Complete guide',
            'author' => 'John Doe',
            'isbn' => '978-1234567890',
            'pages' => 350,
        ]);
        echo "   ✓ Product '{$product->getName()}' created\n\n";

        // 3. Builder - creating an order
        echo "3. Creating an order (Builder)\n";
        $order = (new OrderBuilder())
            ->setCustomer('John Doe', 'john@example.com', '+1234567890')
            ->addProduct($product, 1)
            ->setShippingAddress('123 Main St', 'New York', '10001', 'USA')
            ->setPaymentMethod('stripe')
            ->build();
        echo "   ✓ Order {$order->getId()} created, total {$order->getTotal()}€\n\n";

        // 4. Observer - notifications
        echo "4. Notification system (Observer)\n";
        $orderWithObserver = new Order('ORD-002');
        $orderWithObserver->attach(new EmailNotificationObserver());
        $orderWithObserver->addItem('Laptop', 999.99, 1);
        $orderWithObserver->confirm();
        echo "   ✓ Notifications sent\n\n";

        // 5. Strategy - pricing
        echo "5. Pricing strategy (Strategy)\n";
        $pricingContext = new PatternsZone\Behavioral\Strategy\PricingContext(
            new PatternsZone\Behavioral\Strategy\LoyaltyDiscountStrategy(10),
        );
        $finalPrice = $pricingContext->calculatePrice(100.0);
        echo "   ✓ Price with discount: {$finalPrice}€\n\n";

        // 6. Facade - simplified interface
        echo "6. Simplified shop interface (Facade)\n";
        $facade = new ECommerceFacade();
        $facade->addToCart('book', [
            'name' => 'Test Book',
            'price' => 19.99,
            'description' => 'Test description',
        ]);
        $cart = $facade->getCart();
        echo "   ✓ Product added to cart, total: {$cart['total']}€\n\n";

        echo "🎉 All patterns successfully demonstrated in the e-commerce context!\n";
    }
}

// Run the demonstration only when this file is executed directly
// (not when it is required by the web interface or tests)
$scriptFilename = $_SERVER['SCRIPT_FILENAME'] ?? '';

if (PHP_SAPI === 'cli' && is_string($scriptFilename) && realpath($scriptFilename) === __FILE__) {
    (new DemoRunner())->runAllDemos();
}
