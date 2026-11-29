<?php
require_once __DIR__ . '/../vendor/autoload.php';

use PatternsZone\Behavioral\Observer\EmailNotificationObserver;
use PatternsZone\Behavioral\Observer\Order;
use PatternsZone\Behavioral\Strategy\PricingDemo;
use PatternsZone\Creational\Builder\OrderBuilder;
use PatternsZone\Creational\Factory\ProductFactory;
use PatternsZone\Creational\Singleton\DatabaseConnection;
use PatternsZone\Structural\Facade\ECommerceFacade;

// Обработка AJAX запросов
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
            'message' => 'Singleton обеспечивает единственный экземпляр класса',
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
        throw new RuntimeException('Factory вернула продукт неожиданного типа');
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
            'message' => 'Factory создает объекты без указания их конкретных классов',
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
            'customer' => $order->getCustomer()['name'],
            'total' => $order->getTotal(),
            'items_count' => count($order->getProducts()),
            'message' => 'Builder пошагово создает сложные объекты',
        ],
    ];
}

function demonstrateFacade(): array
{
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

    return [
        'success' => true,
        'data' => [
            'cart' => $cart,
            'message' => 'Facade предоставляет упрощенный интерфейс для сложной подсистемы',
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
            'message' => 'Observer уведомляет о изменениях состояния',
        ],
    ];
}

function demonstrateStrategy(): array
{
    $pricingDemo = new PricingDemo();

    return [
        'success' => true,
        'data' => [
            'message' => 'Strategy позволяет выбирать алгоритм во время выполнения',
            'note' => 'Запустите демо в консоли: php examples/DemoRunner.php',
        ],
    ];
}
?>
<!DOCTYPE html>
<html lang="ru">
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
            <p>Комплексное демонстрационное приложение всех паттернов проектирования</p>
        </div>

        <div class="pattern-category">
            <h2>📦 Creational Patterns (Порождающие)</h2>
            <p class="pattern-count">5 паттернов - создание объектов</p>
        </div>

        <div class="patterns-grid">
            <div class="pattern-card">
                <div class="pattern-header">
                    <div class="pattern-icon">🔒</div>
                    <div class="pattern-title">Singleton</div>
                </div>
                <div class="pattern-description">
                    Обеспечивает единственный экземпляр класса. Используется для подключений к БД, логгеров, кэшей.
                </div>
                <button class="demo-button" onclick="runDemo('singleton_demo')">
                    Запустить демо
                </button>
            </div>

            <div class="pattern-card">
                <div class="pattern-header">
                    <div class="pattern-icon">🏭</div>
                    <div class="pattern-title">Factory</div>
                </div>
                <div class="pattern-description">
                    Создает объекты без указания их конкретных классов. Упрощает добавление новых типов продуктов.
                </div>
                <button class="demo-button" onclick="runDemo('factory_demo')">
                    Запустить демо
                </button>
            </div>

            <div class="pattern-card">
                <div class="pattern-header">
                    <div class="pattern-icon">🏗️</div>
                    <div class="pattern-title">Builder</div>
                </div>
                <div class="pattern-description">
                    Пошаговое создание сложных объектов. Полезен для создания заказов с множеством параметров.
                </div>
                <button class="demo-button" onclick="runDemo('builder_demo')">
                    Запустить демо
                </button>
            </div>

            <div class="pattern-card">
                <div class="pattern-header">
                    <div class="pattern-icon">📋</div>
                    <div class="pattern-title">Prototype</div>
                </div>
                <div class="pattern-description">
                    Создание объектов путем клонирования. Эффективно для создания похожих объектов.
                </div>
                <button class="demo-button" onclick="alert('Запустите: php examples/DemoRunner.php')">
                    См. в консоли
                </button>
            </div>

            <div class="pattern-card">
                <div class="pattern-header">
                    <div class="pattern-icon">🏢</div>
                    <div class="pattern-title">Abstract Factory</div>
                </div>
                <div class="pattern-description">
                    Создание семейств связанных объектов. Используется для различных платежных систем.
                </div>
                <button class="demo-button" onclick="alert('Запустите: php examples/DemoRunner.php')">
                    См. в консоли
                </button>
            </div>
        </div>

        <div class="pattern-category">
            <h2>🏗️ Structural Patterns (Структурные)</h2>
            <p class="pattern-count">7 паттернов - композиция объектов</p>
        </div>

        <div class="patterns-grid">
            <div class="pattern-card">
                <div class="pattern-header">
                    <div class="pattern-icon">🔌</div>
                    <div class="pattern-title">Adapter</div>
                </div>
                <div class="pattern-description">
                    Адаптация интерфейсов для совместной работы. Позволяет использовать несовместимые классы.
                </div>
                <button class="demo-button" onclick="alert('Запустите: php examples/DemoRunner.php')">
                    См. в консоли
                </button>
            </div>

            <div class="pattern-card">
                <div class="pattern-header">
                    <div class="pattern-icon">🌉</div>
                    <div class="pattern-title">Bridge</div>
                </div>
                <div class="pattern-description">
                    Разделение абстракции и реализации. Независимое изменение типов уведомлений и каналов.
                </div>
                <button class="demo-button" onclick="alert('Запустите: php examples/DemoRunner.php')">
                    См. в консоли
                </button>
            </div>

            <div class="pattern-card">
                <div class="pattern-header">
                    <div class="pattern-icon">🌳</div>
                    <div class="pattern-title">Composite</div>
                </div>
                <div class="pattern-description">
                    Композиция объектов в древовидные структуры. Используется для меню, файловых систем.
                </div>
                <button class="demo-button" onclick="alert('Запустите: php examples/DemoRunner.php')">
                    См. в консоли
                </button>
            </div>

            <div class="pattern-card">
                <div class="pattern-header">
                    <div class="pattern-icon">🎨</div>
                    <div class="pattern-title">Decorator</div>
                </div>
                <div class="pattern-description">
                    Динамическое добавление функциональности. Скидки, гарантии, быстрая доставка для товаров.
                </div>
                <button class="demo-button" onclick="alert('Запустите: php examples/DemoRunner.php')">
                    См. в консоли
                </button>
            </div>

            <div class="pattern-card">
                <div class="pattern-header">
                    <div class="pattern-icon">🏛️</div>
                    <div class="pattern-title">Facade</div>
                </div>
                <div class="pattern-description">
                    Упрощенный интерфейс для сложной подсистемы. Скрывает сложность интернет-магазина.
                </div>
                <button class="demo-button" onclick="runDemo('facade_demo')">
                    Запустить демо
                </button>
            </div>

            <div class="pattern-card">
                <div class="pattern-header">
                    <div class="pattern-icon">🪶</div>
                    <div class="pattern-title">Flyweight</div>
                </div>
                <div class="pattern-description">
                    Экономия памяти через разделение общих данных. Эффективно для каталогов товаров.
                </div>
                <button class="demo-button" onclick="alert('Запустите: php examples/DemoRunner.php')">
                    См. в консоли
                </button>
            </div>

            <div class="pattern-card">
                <div class="pattern-header">
                    <div class="pattern-icon">🛡️</div>
                    <div class="pattern-title">Proxy</div>
                </div>
                <div class="pattern-description">
                    Контроль доступа к объектам. Ленивая загрузка, кэширование, логирование.
                </div>
                <button class="demo-button" onclick="alert('Запустите: php examples/DemoRunner.php')">
                    См. в консоли
                </button>
            </div>
        </div>

        <div class="pattern-category">
            <h2>🎭 Behavioral Patterns (Поведенческие)</h2>
            <p class="pattern-count">11 паттернов - взаимодействие объектов</p>
        </div>

        <div class="patterns-grid">
            <div class="pattern-card">
                <div class="pattern-header">
                    <div class="pattern-icon">👁️</div>
                    <div class="pattern-title">Observer</div>
                </div>
                <div class="pattern-description">
                    Уведомления об изменениях состояния. Email уведомления о заказах, обновления инвентаря.
                </div>
                <button class="demo-button" onclick="runDemo('observer_demo')">
                    Запустить демо
                </button>
            </div>

            <div class="pattern-card">
                <div class="pattern-header">
                    <div class="pattern-icon">⚡</div>
                    <div class="pattern-title">Strategy</div>
                </div>
                <div class="pattern-description">
                    Выбор алгоритма во время выполнения. Различные стратегии ценообразования.
                </div>
                <button class="demo-button" onclick="runDemo('strategy_demo')">
                    Запустить демо
                </button>
            </div>

            <div class="pattern-card">
                <div class="pattern-header">
                    <div class="pattern-icon">📝</div>
                    <div class="pattern-title">Command</div>
                </div>
                <div class="pattern-description">
                    Инкапсуляция запросов как объектов. Система заказов с возможностью отмены.
                </div>
                <button class="demo-button" onclick="alert('Запустите: php examples/DemoRunner.php')">
                    См. в консоли
                </button>
            </div>

            <div class="pattern-card">
                <div class="pattern-header">
                    <div class="pattern-icon">🔄</div>
                    <div class="pattern-title">State</div>
                </div>
                <div class="pattern-description">
                    Изменение поведения в зависимости от состояния. Жизненный цикл заказа.
                </div>
                <button class="demo-button" onclick="alert('Запустите: php examples/DemoRunner.php')">
                    См. в консоли
                </button>
            </div>

            <div class="pattern-card">
                <div class="pattern-header">
                    <div class="pattern-icon">📋</div>
                    <div class="pattern-title">Template Method</div>
                </div>
                <div class="pattern-description">
                    Определение скелета алгоритма. Генерация отчетов в разных форматах.
                </div>
                <button class="demo-button" onclick="alert('Запустите: php examples/DemoRunner.php')">
                    См. в консоли
                </button>
            </div>

            <div class="pattern-card">
                <div class="pattern-header">
                    <div class="pattern-icon">⛓️</div>
                    <div class="pattern-title">Chain of Responsibility</div>
                </div>
                <div class="pattern-description">
                    Передача запросов по цепочке обработчиков. Валидация данных пользователя.
                </div>
                <button class="demo-button" onclick="alert('Запустите: php examples/DemoRunner.php')">
                    См. в консоли
                </button>
            </div>

            <div class="pattern-card">
                <div class="pattern-header">
                    <div class="pattern-icon">🔍</div>
                    <div class="pattern-title">Iterator</div>
                </div>
                <div class="pattern-description">
                    Последовательный доступ к элементам коллекции. Различные способы обхода каталога.
                </div>
                <button class="demo-button" onclick="alert('Запустите: php examples/DemoRunner.php')">
                    См. в консоли
                </button>
            </div>

            <div class="pattern-card">
                <div class="pattern-header">
                    <div class="pattern-icon">🤝</div>
                    <div class="pattern-title">Mediator</div>
                </div>
                <div class="pattern-description">
                    Централизованное взаимодействие объектов. Чат-система с модераторами.
                </div>
                <button class="demo-button" onclick="alert('Запустите: php examples/DemoRunner.php')">
                    См. в консоли
                </button>
            </div>

            <div class="pattern-card">
                <div class="pattern-header">
                    <div class="pattern-icon">💾</div>
                    <div class="pattern-title">Memento</div>
                </div>
                <div class="pattern-description">
                    Сохранение и восстановление состояния. История изменений заказа.
                </div>
                <button class="demo-button" onclick="alert('Запустите: php examples/DemoRunner.php')">
                    См. в консоли
                </button>
            </div>

            <div class="pattern-card">
                <div class="pattern-header">
                    <div class="pattern-icon">👤</div>
                    <div class="pattern-title">Visitor</div>
                </div>
                <div class="pattern-description">
                    Добавление операций без изменения классов. Генерация различных отчетов.
                </div>
                <button class="demo-button" onclick="alert('Запустите: php examples/DemoRunner.php')">
                    См. в консоли
                </button>
            </div>
        </div>

        <div class="result-area" id="resultArea">
            <div class="result-title">Результат демонстрации</div>
            <div class="result-content" id="resultContent"></div>
        </div>

        <div class="footer">
            <p>🚀 Для полной демонстрации запустите: <code>php examples/DemoRunner.php</code></p>
            <p>📚 Подробная документация в README.md</p>
        </div>
    </div>

    <script>
        async function runDemo(action) {
            const button = event.target;
            const resultArea = document.getElementById('resultArea');
            const resultContent = document.getElementById('resultContent');
            
            // Показываем загрузку
            button.disabled = true;
            button.textContent = 'Загрузка...';
            resultArea.classList.add('show');
            resultContent.innerHTML = '<div class="loading">Выполняется демонстрация...</div>';
            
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
                    resultContent.innerHTML = `<div class="error">Ошибка: ${result.error}</div>`;
                }
            } catch (error) {
                resultContent.innerHTML = `<div class="error">Ошибка: ${error.message}</div>`;
            } finally {
                button.disabled = false;
                button.textContent = 'Запустить демо';
            }
        }
        
        function displayResult(data, container) {
            let html = `<div class="success">${data.message}</div>`;
            
            if (data.products) {
                html += '<h4>Созданные продукты:</h4>';
                data.products.forEach(product => {
                    html += `<div class="code-block">`;
                    html += `Название: ${product.name}<br>`;
                    html += `Тип: ${product.type}<br>`;
                    html += `Цена: ${product.price}€<br>`;
                    if (product.author) html += `Автор: ${product.author}<br>`;
                    if (product.brand) html += `Бренд: ${product.brand}<br>`;
                    html += `</div>`;
                });
            }
            
            if (data.order_id) {
                html += '<h4>Информация о заказе:</h4>';
                html += `<div class="code-block">`;
                html += `ID заказа: ${data.order_id}<br>`;
                if (data.customer) html += `Клиент: ${data.customer}<br>`;
                if (data.total) html += `Сумма: ${data.total}€<br>`;
                if (data.items_count) html += `Количество товаров: ${data.items_count}<br>`;
                if (data.status) html += `Статус: ${data.status}<br>`;
                html += `</div>`;
            }
            
            if (data.cart) {
                html += '<h4>Содержимое корзины:</h4>';
                html += `<div class="code-block">`;
                html += `Количество позиций: ${data.cart.item_count}<br>`;
                html += `Общая сумма: ${data.cart.total}€<br>`;
                html += `</div>`;
                
                if (data.cart.items && data.cart.items.length > 0) {
                    html += '<h4>Товары в корзине:</h4>';
                    data.cart.items.forEach(item => {
                        html += `<div class="code-block">`;
                        html += `${item.name} - ${item.price}€ x ${item.quantity} = ${item.total}€<br>`;
                        html += `</div>`;
                    });
                }
            }
            
            if (data.same_instance !== undefined) {
                html += '<h4>Результат проверки Singleton:</h4>';
                html += `<div class="code-block">`;
                html += `Один и тот же объект: ${data.same_instance ? 'Да' : 'Нет'}<br>`;
                html += `ID объекта 1: ${data.db1_id}<br>`;
                html += `ID объекта 2: ${data.db2_id}<br>`;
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



