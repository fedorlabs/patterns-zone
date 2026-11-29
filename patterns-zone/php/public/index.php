<?php
require_once __DIR__ . '/../vendor/autoload.php';

use PatternsZone\Behavioral\Observer\EmailNotificationObserver;
use PatternsZone\Behavioral\Observer\Order;
use PatternsZone\Behavioral\Strategy\PricingDemo;
use PatternsZone\Creational\Builder\OrderBuilder;
use PatternsZone\Creational\Factory\ProductFactory;
use PatternsZone\Creational\Singleton\DatabaseConnection;
use PatternsZone\Structural\Facade\ECommerceFacade;

// Handling AJAX requests
if (isset($_POST['action'])) {
    header('Content-Type: application/json');

    try {
        switch ($_POST['action']) {
            case 'singleton_demo':
                echo json_encode(demonstrateSingleton());

                break;

            case 'factory_demo':
                echo json_encode(demonstrateFactory());

                break;

            case 'builder_demo':
                echo json_encode(demonstrateBuilder());

                break;

            case 'facade_demo':
                echo json_encode(demonstrateFacade());

                break;

            case 'observer_demo':
                echo json_encode(demonstrateObserver());

                break;

            case 'strategy_demo':
                echo json_encode(demonstrateStrategy());

                break;

            default:
                echo json_encode(['error' => 'Unknown action']);
        }
    } catch (Exception $e) {
        echo json_encode(['error' => $e->getMessage()]);
    }

    exit;
}

function demonstrateSingleton(): array
{
    $db1 = DatabaseConnection::getInstance();
    $db2 = DatabaseConnection::getInstance();

    return [
        'success' => true,
        'data' => [
            'same_instance' => $db1 === $db2,
            'db1_id' => spl_object_id($db1),
            'db2_id' => spl_object_id($db2),
            'message' => 'Singleton ensures a single instance of a class',
        ],
    ];
}

function demonstrateFactory(): array
{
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

    if (!$book instanceof PatternsZone\Creational\Factory\Products\Book
        || !$laptop instanceof PatternsZone\Creational\Factory\Products\Electronics
    ) {
        throw new RuntimeException('Factory returned a product of an unexpected type');
    }

    return [
        'success' => true,
        'data' => [
            'products' => [
                [
                    'name' => $book->getName(),
                    'type' => $book->getType(),
                    'price' => $book->getPrice(),
                    'author' => $book->getAuthor(),
                ],
                [
                    'name' => $laptop->getName(),
                    'type' => $laptop->getType(),
                    'price' => $laptop->getPrice(),
                    'brand' => $laptop->getBrand(),
                ],
            ],
            'message' => 'Factory creates objects without specifying their concrete classes',
        ],
    ];
}

function demonstrateBuilder(): array
{
    $product = ProductFactory::createProduct('book', [
        'name' => 'PHP Guide',
        'price' => 29.99,
        'description' => 'PHP programming guide',
        'author' => 'Jane Smith',
        'isbn' => '978-0987654321',
        'pages' => 400,
    ]);

    $order = (new OrderBuilder())
        ->setCustomer('John Doe', 'john@example.com', '+1234567890')
        ->addProduct($product, 2)
        ->setShippingAddress('123 Main St', 'New York', '10001', 'USA')
        ->setPaymentMethod('stripe', ['card' => '****1234'])
        ->setShippingMethod('express', 15.99)
        ->build();

    return [
        'success' => true,
        'data' => [
            'order_id' => $order->getId(),
            'customer' => $order->getCustomer()['name'] ?? 'Unknown',
            'total' => $order->getTotal(),
            'items_count' => count($order->getProducts()),
            'message' => 'Builder creates complex objects step by step',
        ],
    ];
}

function demonstrateFacade(): array
{
    $facade = new ECommerceFacade();

    // Adding products to the cart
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

    return [
        'success' => true,
        'data' => [
            'cart' => $cart,
            'message' => 'Facade provides a simplified interface to a complex subsystem',
        ],
    ];
}

function demonstrateObserver(): array
{
    $order = new Order('ORD-001');
    $order->attach(new EmailNotificationObserver());

    $order->addItem('Laptop', 999.99, 1);
    $order->confirm();

    return [
        'success' => true,
        'data' => [
            'order_id' => $order->getId(),
            'status' => 'confirmed',
            'total' => $order->getTotal(),
            'message' => 'Observer notifies about state changes',
        ],
    ];
}

function demonstrateStrategy(): array
{
    $pricingDemo = new PricingDemo();

    return [
        'success' => true,
        'data' => [
            'message' => 'Strategy lets you choose an algorithm at runtime',
            'note' => 'Run the demo in the console: php examples/DemoRunner.php',
        ],
    ];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP Design Patterns Demo</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #333;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }

        .header {
            text-align: center;
            color: white;
            margin-bottom: 40px;
        }

        .header h1 {
            font-size: 3rem;
            margin-bottom: 10px;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
        }

        .header p {
            font-size: 1.2rem;
            opacity: 0.9;
        }

        .patterns-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 20px;
            margin-bottom: 40px;
        }

        .pattern-card {
            background: white;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .pattern-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 40px rgba(0,0,0,0.15);
        }

        .pattern-header {
            display: flex;
            align-items: center;
            margin-bottom: 15px;
        }

        .pattern-icon {
            font-size: 2rem;
            margin-right: 15px;
        }

        .pattern-title {
            font-size: 1.4rem;
            font-weight: bold;
            color: #2c3e50;
        }

        .pattern-description {
            color: #666;
            margin-bottom: 20px;
            line-height: 1.5;
        }

        .demo-button {
            background: linear-gradient(45deg, #667eea, #764ba2);
            color: white;
            border: none;
            padding: 12px 24px;
            border-radius: 25px;
            cursor: pointer;
            font-size: 1rem;
            transition: all 0.3s ease;
            width: 100%;
        }

        .demo-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }

        .demo-button:disabled {
            opacity: 0.6;
            cursor: not-allowed;
            transform: none;
        }

        .result-area {
            background: white;
            border-radius: 15px;
            padding: 25px;
            margin-top: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            display: none;
        }

        .result-area.show {
            display: block;
            animation: fadeIn 0.5s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .result-title {
            font-size: 1.3rem;
            font-weight: bold;
            color: #2c3e50;
            margin-bottom: 15px;
        }

        .result-content {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 8px;
            border-left: 4px solid #667eea;
        }

        .loading {
            text-align: center;
            color: #666;
            font-style: italic;
        }

        .error {
            color: #e74c3c;
            background: #fdf2f2;
            padding: 10px;
            border-radius: 5px;
            border-left: 4px solid #e74c3c;
        }

        .success {
            color: #27ae60;
            background: #f2fdf2;
            padding: 10px;
            border-radius: 5px;
            border-left: 4px solid #27ae60;
        }

        .footer {
            text-align: center;
            color: white;
            margin-top: 40px;
            opacity: 0.8;
        }

        .code-block {
            background: #2c3e50;
            color: #ecf0f1;
            padding: 15px;
            border-radius: 8px;
            font-family: 'Courier New', monospace;
            font-size: 0.9rem;
            overflow-x: auto;
            margin: 10px 0;
        }

        .pattern-category {
            background: rgba(255,255,255,0.1);
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 30px;
            color: white;
        }

        .pattern-category h2 {
            font-size: 1.8rem;
            margin-bottom: 15px;
            text-align: center;
        }

        .pattern-count {
            text-align: center;
            font-size: 0.9rem;
            opacity: 0.8;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🎯 PHP Design Patterns</h1>
            <p>A comprehensive demo application of all design patterns</p>
        </div>

        <div class="pattern-category">
            <h2>📦 Creational Patterns</h2>
            <p class="pattern-count">5 patterns - object creation</p>
        </div>

        <div class="patterns-grid">
            <div class="pattern-card">
                <div class="pattern-header">
                    <div class="pattern-icon">🔒</div>
                    <div class="pattern-title">Singleton</div>
                </div>
                <div class="pattern-description">
                    Ensures a single instance of a class. Used for DB connections, loggers, caches.
                </div>
                <button class="demo-button" onclick="runDemo('singleton_demo')">
                    Run demo
                </button>
            </div>

            <div class="pattern-card">
                <div class="pattern-header">
                    <div class="pattern-icon">🏭</div>
                    <div class="pattern-title">Factory</div>
                </div>
                <div class="pattern-description">
                    Creates objects without specifying their concrete classes. Makes adding new product types easy.
                </div>
                <button class="demo-button" onclick="runDemo('factory_demo')">
                    Run demo
                </button>
            </div>

            <div class="pattern-card">
                <div class="pattern-header">
                    <div class="pattern-icon">🏗️</div>
                    <div class="pattern-title">Builder</div>
                </div>
                <div class="pattern-description">
                    Step-by-step construction of complex objects. Useful for orders with many parameters.
                </div>
                <button class="demo-button" onclick="runDemo('builder_demo')">
                    Run demo
                </button>
            </div>

            <div class="pattern-card">
                <div class="pattern-header">
                    <div class="pattern-icon">📋</div>
                    <div class="pattern-title">Prototype</div>
                </div>
                <div class="pattern-description">
                    Creating objects by cloning. Efficient for creating similar objects.
                </div>
                <button class="demo-button" onclick="alert('Run: php examples/DemoRunner.php')">
                    See in console
                </button>
            </div>

            <div class="pattern-card">
                <div class="pattern-header">
                    <div class="pattern-icon">🏢</div>
                    <div class="pattern-title">Abstract Factory</div>
                </div>
                <div class="pattern-description">
                    Creating families of related objects. Used for different payment systems.
                </div>
                <button class="demo-button" onclick="alert('Run: php examples/DemoRunner.php')">
                    See in console
                </button>
            </div>
        </div>

        <div class="pattern-category">
            <h2>🏗️ Structural Patterns</h2>
            <p class="pattern-count">7 patterns - object composition</p>
        </div>

        <div class="patterns-grid">
            <div class="pattern-card">
                <div class="pattern-header">
                    <div class="pattern-icon">🔌</div>
                    <div class="pattern-title">Adapter</div>
                </div>
                <div class="pattern-description">
                    Adapting interfaces to work together. Allows using incompatible classes.
                </div>
                <button class="demo-button" onclick="alert('Run: php examples/DemoRunner.php')">
                    See in console
                </button>
            </div>

            <div class="pattern-card">
                <div class="pattern-header">
                    <div class="pattern-icon">🌉</div>
                    <div class="pattern-title">Bridge</div>
                </div>
                <div class="pattern-description">
                    Separating abstraction from implementation. Notification types and channels evolve independently.
                </div>
                <button class="demo-button" onclick="alert('Run: php examples/DemoRunner.php')">
                    See in console
                </button>
            </div>

            <div class="pattern-card">
                <div class="pattern-header">
                    <div class="pattern-icon">🌳</div>
                    <div class="pattern-title">Composite</div>
                </div>
                <div class="pattern-description">
                    Composing objects into tree structures. Used for menus, file systems.
                </div>
                <button class="demo-button" onclick="alert('Run: php examples/DemoRunner.php')">
                    See in console
                </button>
            </div>

            <div class="pattern-card">
                <div class="pattern-header">
                    <div class="pattern-icon">🎨</div>
                    <div class="pattern-title">Decorator</div>
                </div>
                <div class="pattern-description">
                    Adding functionality dynamically. Discounts, warranties, fast shipping for products.
                </div>
                <button class="demo-button" onclick="alert('Run: php examples/DemoRunner.php')">
                    See in console
                </button>
            </div>

            <div class="pattern-card">
                <div class="pattern-header">
                    <div class="pattern-icon">🏛️</div>
                    <div class="pattern-title">Facade</div>
                </div>
                <div class="pattern-description">
                    Simplified interface to a complex subsystem. Hides the complexity of an online store.
                </div>
                <button class="demo-button" onclick="runDemo('facade_demo')">
                    Run demo
                </button>
            </div>

            <div class="pattern-card">
                <div class="pattern-header">
                    <div class="pattern-icon">🪶</div>
                    <div class="pattern-title">Flyweight</div>
                </div>
                <div class="pattern-description">
                    Saving memory by sharing common data. Efficient for product catalogs.
                </div>
                <button class="demo-button" onclick="alert('Run: php examples/DemoRunner.php')">
                    See in console
                </button>
            </div>

            <div class="pattern-card">
                <div class="pattern-header">
                    <div class="pattern-icon">🛡️</div>
                    <div class="pattern-title">Proxy</div>
                </div>
                <div class="pattern-description">
                    Controlling access to objects. Lazy loading, caching, logging.
                </div>
                <button class="demo-button" onclick="alert('Run: php examples/DemoRunner.php')">
                    See in console
                </button>
            </div>
        </div>

        <div class="pattern-category">
            <h2>🎭 Behavioral Patterns</h2>
            <p class="pattern-count">11 patterns - object interaction</p>
        </div>

        <div class="patterns-grid">
            <div class="pattern-card">
                <div class="pattern-header">
                    <div class="pattern-icon">👁️</div>
                    <div class="pattern-title">Observer</div>
                </div>
                <div class="pattern-description">
                    Notifications about state changes. Order emails, inventory updates.
                </div>
                <button class="demo-button" onclick="runDemo('observer_demo')">
                    Run demo
                </button>
            </div>

            <div class="pattern-card">
                <div class="pattern-header">
                    <div class="pattern-icon">⚡</div>
                    <div class="pattern-title">Strategy</div>
                </div>
                <div class="pattern-description">
                    Selecting an algorithm at runtime. Various pricing strategies.
                </div>
                <button class="demo-button" onclick="runDemo('strategy_demo')">
                    Run demo
                </button>
            </div>

            <div class="pattern-card">
                <div class="pattern-header">
                    <div class="pattern-icon">📝</div>
                    <div class="pattern-title">Command</div>
                </div>
                <div class="pattern-description">
                    Encapsulating requests as objects. Order system with undo support.
                </div>
                <button class="demo-button" onclick="alert('Run: php examples/DemoRunner.php')">
                    See in console
                </button>
            </div>

            <div class="pattern-card">
                <div class="pattern-header">
                    <div class="pattern-icon">🔄</div>
                    <div class="pattern-title">State</div>
                </div>
                <div class="pattern-description">
                    Changing behavior depending on state. Order lifecycle.
                </div>
                <button class="demo-button" onclick="alert('Run: php examples/DemoRunner.php')">
                    See in console
                </button>
            </div>

            <div class="pattern-card">
                <div class="pattern-header">
                    <div class="pattern-icon">📋</div>
                    <div class="pattern-title">Template Method</div>
                </div>
                <div class="pattern-description">
                    Defining the skeleton of an algorithm. Report generation in different formats.
                </div>
                <button class="demo-button" onclick="alert('Run: php examples/DemoRunner.php')">
                    See in console
                </button>
            </div>

            <div class="pattern-card">
                <div class="pattern-header">
                    <div class="pattern-icon">⛓️</div>
                    <div class="pattern-title">Chain of Responsibility</div>
                </div>
                <div class="pattern-description">
                    Passing requests along a chain of handlers. User data validation.
                </div>
                <button class="demo-button" onclick="alert('Run: php examples/DemoRunner.php')">
                    See in console
                </button>
            </div>

            <div class="pattern-card">
                <div class="pattern-header">
                    <div class="pattern-icon">🔍</div>
                    <div class="pattern-title">Iterator</div>
                </div>
                <div class="pattern-description">
                    Sequential access to collection elements. Different ways to traverse the catalog.
                </div>
                <button class="demo-button" onclick="alert('Run: php examples/DemoRunner.php')">
                    See in console
                </button>
            </div>

            <div class="pattern-card">
                <div class="pattern-header">
                    <div class="pattern-icon">🤝</div>
                    <div class="pattern-title">Mediator</div>
                </div>
                <div class="pattern-description">
                    Centralized object interaction. Chat system with moderators.
                </div>
                <button class="demo-button" onclick="alert('Run: php examples/DemoRunner.php')">
                    See in console
                </button>
            </div>

            <div class="pattern-card">
                <div class="pattern-header">
                    <div class="pattern-icon">💾</div>
                    <div class="pattern-title">Memento</div>
                </div>
                <div class="pattern-description">
                    Saving and restoring state. Order change history.
                </div>
                <button class="demo-button" onclick="alert('Run: php examples/DemoRunner.php')">
                    See in console
                </button>
            </div>

            <div class="pattern-card">
                <div class="pattern-header">
                    <div class="pattern-icon">👤</div>
                    <div class="pattern-title">Visitor</div>
                </div>
                <div class="pattern-description">
                    Adding operations without changing classes. Generating various reports.
                </div>
                <button class="demo-button" onclick="alert('Run: php examples/DemoRunner.php')">
                    See in console
                </button>
            </div>
        </div>

        <div class="result-area" id="resultArea">
            <div class="result-title">Demo result</div>
            <div class="result-content" id="resultContent"></div>
        </div>

        <div class="footer">
            <p>🚀 For the full demo run: <code>php examples/DemoRunner.php</code></p>
            <p>📚 Full documentation in README.md</p>
        </div>
    </div>

    <script>
        async function runDemo(action) {
            const button = event.target;
            const resultArea = document.getElementById('resultArea');
            const resultContent = document.getElementById('resultContent');
            
            // Show loading state
            button.disabled = true;
            button.textContent = 'Loading...';
            resultArea.classList.add('show');
            resultContent.innerHTML = '<div class="loading">Running demo...</div>';
            
            try {
                const formData = new FormData();
                formData.append('action', action);
                
                const response = await fetch('', {
                    method: 'POST',
                    body: formData
                });
                
                const result = await response.json();
                
                if (result.success) {
                    displayResult(result.data, resultContent);
                } else {
                    resultContent.innerHTML = `<div class="error">Error: ${result.error}</div>`;
                }
            } catch (error) {
                resultContent.innerHTML = `<div class="error">Error: ${error.message}</div>`;
            } finally {
                button.disabled = false;
                button.textContent = 'Run demo';
            }
        }
        
        function displayResult(data, container) {
            let html = `<div class="success">${data.message}</div>`;
            
            if (data.products) {
                html += '<h4>Created products:</h4>';
                data.products.forEach(product => {
                    html += `<div class="code-block">`;
                    html += `Name: ${product.name}<br>`;
                    html += `Type: ${product.type}<br>`;
                    html += `Price: ${product.price}€<br>`;
                    if (product.author) html += `Author: ${product.author}<br>`;
                    if (product.brand) html += `Brand: ${product.brand}<br>`;
                    html += `</div>`;
                });
            }
            
            if (data.order_id) {
                html += '<h4>Order information:</h4>';
                html += `<div class="code-block">`;
                html += `Order ID: ${data.order_id}<br>`;
                if (data.customer) html += `Customer: ${data.customer}<br>`;
                if (data.total) html += `Total: ${data.total}€<br>`;
                if (data.items_count) html += `Items count: ${data.items_count}<br>`;
                if (data.status) html += `Status: ${data.status}<br>`;
                html += `</div>`;
            }
            
            if (data.cart) {
                html += '<h4>Cart contents:</h4>';
                html += `<div class="code-block">`;
                html += `Item count: ${data.cart.item_count}<br>`;
                html += `Total amount: ${data.cart.total}€<br>`;
                html += `</div>`;
                
                if (data.cart.items && data.cart.items.length > 0) {
                    html += '<h4>Products in cart:</h4>';
                    data.cart.items.forEach(item => {
                        html += `<div class="code-block">`;
                        html += `${item.name} - ${item.price}€ x ${item.quantity} = ${item.total}€<br>`;
                        html += `</div>`;
                    });
                }
            }
            
            if (data.same_instance !== undefined) {
                html += '<h4>Singleton check result:</h4>';
                html += `<div class="code-block">`;
                html += `Same object: ${data.same_instance ? 'Yes' : 'No'}<br>`;
                html += `Object ID 1: ${data.db1_id}<br>`;
                html += `Object ID 2: ${data.db2_id}<br>`;
                html += `</div>`;
            }
            
            if (data.note) {
                html += `<div class="code-block">${data.note}</div>`;
            }
            
            container.innerHTML = html;
        }
    </script>
</body>
</html>



