# 🎯 PHP Design Patterns - Comprehensive Demo

A complete demo application showcasing all 23 Gang of Four design patterns in the context of an e-commerce store with a blog.

## 📋 Table of Contents

- [About](#about)
- [Installation](#installation)
- [Project Structure](#project-structure)
- [Design Patterns](#design-patterns)
  - [Creational Patterns](#creational-patterns)
  - [Structural Patterns](#structural-patterns)
  - [Behavioral Patterns](#behavioral-patterns)
- [Running the Demo](#running-the-demo)
- [Usage Examples](#usage-examples)
- [Web Interface](#web-interface)
- [Testing](#testing)
- [Contributing](#contributing)

## 🎯 About

This project is a comprehensive demo application implementing all the major design patterns in PHP. Each pattern is shown in the context of a real-world e-commerce store with a blog, making them easier to learn and understand.

### Features

- ✅ **23 design patterns** — all the classic GoF patterns
- 🛒 **Real-world context** — an e-commerce store with a blog
- 📚 **Detailed comments** — every pattern is explained
- 🎮 **Interactive demos** — run them and see the output
- 🌐 **Interactive web interface** — run all 23 demos in your browser
- 🧪 **Tests** — verify everything works

## 🚀 Installation

### Requirements

- PHP 8.3 or higher
- Composer
- A web server (or PHP's built-in server) for the web interface

### Install dependencies

```bash
# Clone the repository
git clone https://github.com/fedorlabs/patterns-zone.git
cd patterns-zone/php

# Install dependencies
composer install
```

### Configuration

```bash
# Create a config file (optional)
cp config.example.php config.php
```

## 📁 Project Structure

```
php/
├── src/                          # Pattern source code
│   ├── Creational/              # Creational patterns
│   │   ├── Singleton/           # Singleton
│   │   ├── Factory/             # Factory
│   │   ├── Builder/             # Builder
│   │   ├── Prototype/           # Prototype
│   │   └── AbstractFactory/     # Abstract Factory
│   ├── Structural/              # Structural patterns
│   │   ├── Adapter/             # Adapter
│   │   ├── Bridge/              # Bridge
│   │   ├── Composite/           # Composite
│   │   ├── Decorator/           # Decorator
│   │   ├── Facade/              # Facade
│   │   ├── Flyweight/           # Flyweight
│   │   └── Proxy/               # Proxy
│   └── Behavioral/              # Behavioral patterns
│       ├── Observer/            # Observer
│       ├── Strategy/            # Strategy
│       ├── Command/             # Command
│       ├── State/               # State
│       ├── TemplateMethod/      # Template Method
│       ├── ChainOfResponsibility/ # Chain of Responsibility
│       ├── Iterator/            # Iterator
│       ├── Mediator/            # Mediator
│       ├── Memento/             # Memento
│       ├── Visitor/             # Visitor
│       └── Interpreter/         # Interpreter
├── examples/                    # Usage examples
│   └── DemoRunner.php          # Main demo script
├── public/                      # Web interface
│   └── index.php               # Main page
├── tests/                       # Tests
├── composer.json               # Dependencies
└── README.md                   # Documentation
```

## 🎨 Design Patterns

### Creational Patterns

#### 1. Singleton
**Purpose**: Ensures a class has only one instance.

**Example**: Database connection.

```php
$db1 = DatabaseConnection::getInstance();
$db2 = DatabaseConnection::getInstance();
// $db1 and $db2 are the same object
```

**File**: `src/Creational/Singleton/DatabaseConnection.php`

#### 2. Factory
**Purpose**: Creates objects without specifying their concrete classes.

**Example**: Creating different product types.

```php
$book = ProductFactory::createProduct('book', [
    'name' => 'PHP Guide',
    'price' => 29.99,
    'author' => 'John Doe'
]);
```

**File**: `src/Creational/Factory/ProductFactory.php`

#### 3. Builder
**Purpose**: Step-by-step construction of complex objects.

**Example**: Building orders with many parameters.

```php
$order = (new OrderBuilder())
    ->setCustomer('John Doe', 'john@example.com', '+1234567890')
    ->addProduct($product, 2)
    ->setShippingAddress('123 Main St', 'New York', '10001', 'USA')
    ->build();
```

**File**: `src/Creational/Builder/OrderBuilder.php`

#### 4. Prototype
**Purpose**: Creating objects by cloning.

**Example**: Creating user profiles.

```php
$originalProfile = new UserProfile('admin', 'admin@example.com');
$clonedProfile = $originalProfile->clone();
```

**File**: `src/Creational/Prototype/UserProfile.php`

#### 5. Abstract Factory
**Purpose**: Creating families of related objects.

**Example**: Payment systems (Stripe, PayPal, Bank Transfer).

```php
$stripeFactory = PaymentGatewayFactory::createFactory('stripe');
$gateway = $stripeFactory->createGateway();
$validator = $stripeFactory->createValidator();
```

**File**: `src/Creational/AbstractFactory/PaymentGatewayFactory.php`

### Structural Patterns

#### 1. Adapter
**Purpose**: Adapting interfaces so they can work together.

**Example**: Different email services (SendGrid, Mailgun).

```php
$sendGridAdapter = EmailServiceFactory::createAdapter('sendgrid');
$sendGridAdapter->sendEmail('user@example.com', 'Subject', 'Message');
```

**File**: `src/Structural/Adapter/EmailServiceAdapter.php`

#### 2. Bridge
**Purpose**: Separating abstraction from implementation.

**Example**: Notification system (types × channels).

```php
$emailChannel = NotificationFactory::createChannel('email');
$orderNotification = NotificationFactory::createNotification('order', $emailChannel);
```

**File**: `src/Structural/Bridge/NotificationBridge.php`

#### 3. Composite
**Purpose**: Composing objects into tree structures.

**Example**: Website menu.

```php
$mainMenu = MenuFactory::createMainMenu();
echo $mainMenu->render();
```

**File**: `src/Structural/Composite/MenuComposite.php`

#### 4. Decorator
**Purpose**: Dynamically adding functionality.

**Example**: Extra services for products.

```php
$discountedProduct = DecoratedProductFactory::createDiscountedProduct($product, 15);
$fastShippingProduct = DecoratedProductFactory::createFastShippingProduct($discountedProduct);
```

**File**: `src/Structural/Decorator/ProductDecorator.php`

#### 5. Facade
**Purpose**: A simplified interface to a complex subsystem.

**Example**: Simplified e-commerce API.

```php
$facade = new ECommerceFacade();
$facade->addToCart('book', $productData);
$order = $facade->placeOrder($customerData, $shippingData);
```

**File**: `src/Structural/Facade/ECommerceFacade.php`

#### 6. Flyweight
**Purpose**: Saving memory by sharing common data.

**Example**: Product catalog with shared attributes.

```php
$catalog = new ProductCatalog();
$catalog->addProduct('T-Shirt 1', 19.99, 'TSH1', 10, 'Black', 'M', 'clothing', 'Nike', 'Cotton');
// Shared data is reused for all Nike T-shirts
```

**File**: `src/Structural/Flyweight/ProductFlyweight.php`

#### 7. Proxy
**Purpose**: Controlling access to objects.

**Example**: Lazy loading, caching, logging.

```php
$proxy = new LoggingProductProxy('BOOK001');
$name = $proxy->getName(); // Lazy loading + logging
```

**File**: `src/Structural/Proxy/ProductProxy.php`

### Behavioral Patterns

#### 1. Observer
**Purpose**: Notifications about state changes.

**Example**: Order notifications.

```php
$order = new Order('ORD-001');
$order->attach(new EmailNotificationObserver());
$order->attach(new InventoryObserver());
$order->confirm(); // Sends notifications to all observers
```

**File**: `src/Behavioral/Observer/OrderObserver.php`

#### 2. Strategy
**Purpose**: Selecting an algorithm at runtime.

**Example**: Different pricing strategies.

```php
$pricingContext = new PricingContext(new LoyaltyDiscountStrategy(10));
$finalPrice = $pricingContext->calculatePrice(100.0);
```

**File**: `src/Behavioral/Strategy/PricingStrategy.php`

#### 3. Command
**Purpose**: Encapsulating requests as objects.

**Example**: Order system with undo support.

```php
$invoker = new OrderInvoker();
$createOrderCmd = new CreateOrderCommand($orderSystem, 'ORD-001', 'John Doe');
$invoker->executeCommand($createOrderCmd);
$invoker->undoLastCommand(); // Undo
```

**File**: `src/Behavioral/Command/OrderCommand.php`

#### 4. State
**Purpose**: Changing behavior based on state.

**Example**: Order lifecycle.

```php
$order = new Order('ORD-001', 'John Doe');
$order->processOrder(); // pending -> confirmed
$order->shipOrder();    // confirmed -> shipped
$order->deliverOrder(); // shipped -> delivered
```

**File**: `src/Behavioral/State/OrderState.php`

#### 5. Template Method
**Purpose**: Defining the skeleton of an algorithm.

**Example**: Report generation in different formats.

```php
$htmlReport = new HTMLReport();
$jsonReport = new JSONReport();
$csvReport = new CSVReport();

$htmlReport->generateReport($data); // HTML format
$jsonReport->generateReport($data); // JSON format
```

**File**: `src/Behavioral/TemplateMethod/ReportTemplate.php`

#### 6. Chain of Responsibility
**Purpose**: Passing requests along a chain of handlers.

**Example**: Data validation.

```php
$validationChain = ValidationChainFactory::createUserRegistrationChain();
$result = $validationChain->handle($userData);
```

**File**: `src/Behavioral/ChainOfResponsibility/ValidationChain.php`

#### 7. Iterator
**Purpose**: Sequential access to collection elements.

**Example**: Different ways of traversing the product catalog.

```php
$iterator = ProductIteratorFactory::createIterator('type', $collection, 'book');
foreach ($iterator as $product) {
    echo $product->getName();
}
```

**File**: `src/Behavioral/Iterator/ProductIterator.php`

#### 8. Mediator
**Purpose**: Centralized communication between objects.

**Example**: Chat system.

```php
$mediator = new ChatMediator();
$user1 = new RegularUser('Alice', $mediator);
$user2 = new Moderator('Bob', $mediator);
$mediator->addUser($user1);
$mediator->addUser($user2);
$user1->sendMessage('Hello!'); // Sent through the mediator
```

**File**: `src/Behavioral/Mediator/ChatMediator.php`

#### 9. Memento
**Purpose**: Saving and restoring state.

**Example**: Order change history.

```php
$order = new Order('ORD-001', 'John Doe');
$caretaker = new OrderCaretaker($order);
$caretaker->saveSnapshot('Initial state');
$order->addItem('Laptop', 1, 999.99);
$caretaker->restoreLastSnapshot(); // Restore
```

**File**: `src/Behavioral/Memento/OrderMemento.php`

#### 10. Visitor
**Purpose**: Adding operations without changing classes.

**Example**: Generating different reports.

```php
$inventoryVisitor = new InventoryReportVisitor();
$priceVisitor = new PriceReportVisitor();
$jsonVisitor = new JSONReportVisitor();

$product->accept($inventoryVisitor); // Inventory report
$product->accept($priceVisitor);     // Price report
$product->accept($jsonVisitor);      // JSON report
```

**File**: `src/Behavioral/Visitor/ReportVisitor.php`

#### 11. Interpreter
**Purpose**: Interpreting expressions in a simple language.

**Example**: A search DSL for filtering the product catalog.

```php
$parser = new SearchQueryParser();
$expression = $parser->parse('category = book AND price < 35');
$filtered = array_filter($products, fn ($p) => $expression->interpret($p));
```

**File**: `src/Behavioral/Interpreter/SearchQueryParser.php`

## 🎮 Running the Demo

### Command line

```bash
# Run the full demo of all patterns
php examples/DemoRunner.php

# Run a specific pattern demo (example)
php examples/SingletonDemo.php
```

### Web interface

```bash
# Start PHP's built-in server
php -S localhost:8000 -t public

# Open in your browser
open http://localhost:8000
```

## 📖 Usage Examples

### Basic example

```php
<?php
require_once 'vendor/autoload.php';

use PatternsZone\Creational\Factory\ProductFactory;
use PatternsZone\Creational\Builder\OrderBuilder;

// Create a product
$product = ProductFactory::createProduct('book', [
    'name' => 'PHP Design Patterns',
    'price' => 29.99,
    'description' => 'Complete guide to design patterns',
    'author' => 'John Doe',
    'isbn' => '978-1234567890',
    'pages' => 350
]);

// Create an order
$order = (new OrderBuilder())
    ->setCustomer('John Doe', 'john@example.com', '+1234567890')
    ->addProduct($product, 1)
    ->setShippingAddress('123 Main St', 'New York', '10001', 'USA')
    ->build();

echo "Order created: {$order->getId()}\n";
echo "Total: {$order->getTotal()}€\n";
```

### Integrated example

```php
<?php
require_once 'vendor/autoload.php';

use PatternsZone\Structural\Facade\ECommerceFacade;

// Use the facade for simplified interaction
$facade = new ECommerceFacade();

// Add products to the cart
$facade->addToCart('book', [
    'name' => 'PHP Guide',
    'price' => 29.99,
    'description' => 'Programming guide'
]);

$facade->addToCart('electronics', [
    'name' => 'Laptop',
    'price' => 999.99,
    'description' => 'Professional laptop'
]);

// Place the order
$order = $facade->placeOrder([
    'name' => 'John Doe',
    'email' => 'john@example.com',
    'phone' => '+1234567890'
], [
    'address' => '123 Main St',
    'city' => 'New York',
    'postal_code' => '10001',
    'country' => 'USA'
]);

if ($order['success']) {
    echo "Order placed: {$order['order_id']}\n";
    echo "Total: {$order['total']}€\n";
}
```

## 🌐 Web Interface

The project includes an interactive web interface for exploring the patterns:

- **Main page** — overview of all 23 patterns as cards
- **Interactive demos** — every card has a **Run demo** button that executes the real demo code and shows the live console output right inside the card
- **Clear button** — resets the output of a card

### Starting the web interface

```bash
# Easiest way — PHP's built-in server via Composer
composer web        # opens at http://localhost:8000

# Or directly
php -S localhost:8000 -t public

# Or with Docker
docker run -p 8000:80 -v $(pwd)/public:/var/www/html php:8.5-apache
```

No framework or build step is required — plain PHP and vanilla JavaScript.

## 🧪 Testing

```bash
# Run all tests
composer test

# Run tests for a specific pattern
vendor/bin/phpunit tests/SingletonTest.php

# Run the full analysis (code style + static analysis + tests)
composer analyse
```

## 🤝 Contributing

Contributions are welcome! Here's how you can help:

### How to contribute

1. **Fork** the repository
2. Create a **feature branch** (`git checkout -b feature/amazing-feature`)
3. **Commit** your changes (`git commit -m 'Add amazing feature'`)
4. **Push** to the branch (`git push origin feature/amazing-feature`)
5. Open a **Pull Request**

### What can be improved

- 📝 **Documentation** — improve the README, add examples
- 🧪 **Tests** — increase coverage, add edge cases
- 🎨 **UI/UX** — improve the web interface
- 🚀 **Performance** — optimize the code
- 🌍 **Localization** — translations into other languages
- 📱 **Mobile version** — responsive design

### Code standards

- Follow the **PSR-12** standard
- Add **type declarations** where possible
- Cover code with **tests**
- Document **complex logic**

Before submitting, run `composer analyse` to check code style, static analysis, and tests.

## 📄 License

This project is released under the MIT License. See the [LICENSE](LICENSE) file for details.

---

⭐ **If you found this project useful, give it a star!** ⭐
