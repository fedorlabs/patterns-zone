# 🎯 PHP Design Patterns - Comprehensive Demo

Полное демонстрационное приложение, показывающее все 23 паттерна проектирования в контексте интернет-магазина с блогом.

## 📋 Содержание

- [О проекте](#о-проекте)
- [Установка](#установка)
- [Структура проекта](#структура-проекта)
- [Паттерны проектирования](#паттерны-проектирования)
  - [Creational Patterns (Порождающие)](#creational-patterns)
  - [Structural Patterns (Структурные)](#structural-patterns)
  - [Behavioral Patterns (Поведенческие)](#behavioral-patterns)
- [Запуск демонстрации](#запуск-демонстрации)
- [Примеры использования](#примеры-использования)
- [Веб-интерфейс](#веб-интерфейс)
- [Тестирование](#тестирование)
- [Вклад в проект](#вклад-в-проект)

## 🎯 О проекте

Этот проект представляет собой комплексное демонстрационное приложение, реализующее все основные паттерны проектирования в PHP. Каждый паттерн показан в контексте реального интернет-магазина с блогом, что делает изучение более практичным и понятным.

### Особенности проекта:

- ✅ **23 паттерна проектирования** - все основные паттерны из GoF
- 🛒 **Реальный контекст** - интернет-магазин с блогом
- 📚 **Подробные комментарии** - каждый паттерн объяснен
- 🎮 **Интерактивные демо** - можно запустить и посмотреть
- 🌐 **Веб-интерфейс** - удобный просмотр через браузер
- 🧪 **Тесты** - проверка работоспособности

## 🚀 Установка

### Требования

- PHP 8.0 или выше
- Composer
- Веб-сервер (Apache/Nginx) для веб-интерфейса

### Установка зависимостей

```bash
# Клонируем репозиторий
git clone https://github.com/your-username/php-design-patterns.git
cd php-design-patterns

# Устанавливаем зависимости
composer install
```

### Настройка

```bash
# Создаем конфигурационный файл (опционально)
cp .env.example .env

# Устанавливаем права доступа
chmod +x examples/DemoRunner.php
```

## 📁 Структура проекта

```
php/
├── src/                          # Исходный код паттернов
│   ├── Creational/              # Порождающие паттерны
│   │   ├── Singleton/           # Одиночка
│   │   ├── Factory/             # Фабрика
│   │   ├── Builder/             # Строитель
│   │   ├── Prototype/           # Прототип
│   │   └── AbstractFactory/     # Абстрактная фабрика
│   ├── Structural/              # Структурные паттерны
│   │   ├── Adapter/             # Адаптер
│   │   ├── Bridge/              # Мост
│   │   ├── Composite/           # Компоновщик
│   │   ├── Decorator/           # Декоратор
│   │   ├── Facade/              # Фасад
│   │   ├── Flyweight/           # Приспособленец
│   │   └── Proxy/               # Заместитель
│   └── Behavioral/              # Поведенческие паттерны
│       ├── Observer/            # Наблюдатель
│       ├── Strategy/            # Стратегия
│       ├── Command/             # Команда
│       ├── State/               # Состояние
│       ├── TemplateMethod/      # Шаблонный метод
│       ├── ChainOfResponsibility/ # Цепочка обязанностей
│       ├── Iterator/            # Итератор
│       ├── Mediator/            # Посредник
│       ├── Memento/             # Снимок
│       └── Visitor/             # Посетитель
├── examples/                    # Примеры использования
│   └── DemoRunner.php          # Главный демо-скрипт
├── public/                      # Веб-интерфейс
│   ├── index.php               # Главная страница
│   ├── css/                    # Стили
│   └── js/                     # JavaScript
├── tests/                       # Тесты
├── composer.json               # Зависимости
└── README.md                   # Документация
```

## 🎨 Паттерны проектирования

### Creational Patterns (Порождающие)

#### 1. Singleton (Одиночка)
**Назначение**: Обеспечивает единственный экземпляр класса.

**Пример использования**: Подключение к базе данных.

```php
$db1 = DatabaseConnection::getInstance();
$db2 = DatabaseConnection::getInstance();
// $db1 и $db2 - один и тот же объект
```

**Файл**: `src/Creational/Singleton/DatabaseConnection.php`

#### 2. Factory (Фабрика)
**Назначение**: Создает объекты без указания их конкретных классов.

**Пример использования**: Создание различных типов продуктов.

```php
$book = ProductFactory::createProduct('book', [
    'name' => 'PHP Guide',
    'price' => 29.99,
    'author' => 'John Doe'
]);
```

**Файл**: `src/Creational/Factory/ProductFactory.php`

#### 3. Builder (Строитель)
**Назначение**: Пошаговое создание сложных объектов.

**Пример использования**: Создание заказов с множеством параметров.

```php
$order = (new OrderBuilder())
    ->setCustomer('John Doe', 'john@example.com', '+1234567890')
    ->addProduct($product, 2)
    ->setShippingAddress('123 Main St', 'New York', '10001', 'USA')
    ->build();
```

**Файл**: `src/Creational/Builder/OrderBuilder.php`

#### 4. Prototype (Прототип)
**Назначение**: Создание объектов путем клонирования.

**Пример использования**: Создание пользовательских профилей.

```php
$originalProfile = new UserProfile('admin', 'admin@example.com');
$clonedProfile = $originalProfile->clone();
```

**Файл**: `src/Creational/Prototype/UserProfile.php`

#### 5. Abstract Factory (Абстрактная фабрика)
**Назначение**: Создание семейств связанных объектов.

**Пример использования**: Платежные системы (Stripe, PayPal, Bank Transfer).

```php
$stripeFactory = PaymentGatewayFactory::createFactory('stripe');
$gateway = $stripeFactory->createGateway();
$validator = $stripeFactory->createValidator();
```

**Файл**: `src/Creational/AbstractFactory/PaymentGatewayFactory.php`

### Structural Patterns (Структурные)

#### 1. Adapter (Адаптер)
**Назначение**: Адаптация интерфейсов для совместной работы.

**Пример использования**: Различные email-сервисы (SendGrid, Mailgun).

```php
$sendGridAdapter = EmailServiceFactory::createAdapter('sendgrid');
$sendGridAdapter->sendEmail('user@example.com', 'Subject', 'Message');
```

**Файл**: `src/Structural/Adapter/EmailServiceAdapter.php`

#### 2. Bridge (Мост)
**Назначение**: Разделение абстракции и реализации.

**Пример использования**: Система уведомлений (типы × каналы).

```php
$emailChannel = NotificationFactory::createChannel('email');
$orderNotification = NotificationFactory::createNotification('order', $emailChannel);
```

**Файл**: `src/Structural/Bridge/NotificationBridge.php`

#### 3. Composite (Компоновщик)
**Назначение**: Композиция объектов в древовидные структуры.

**Пример использования**: Меню сайта.

```php
$mainMenu = MenuFactory::createMainMenu();
echo $mainMenu->render();
```

**Файл**: `src/Structural/Composite/MenuComposite.php`

#### 4. Decorator (Декоратор)
**Назначение**: Динамическое добавление функциональности.

**Пример использования**: Дополнительные услуги для товаров.

```php
$discountedProduct = DecoratedProductFactory::createDiscountedProduct($product, 15);
$fastShippingProduct = DecoratedProductFactory::createFastShippingProduct($discountedProduct);
```

**Файл**: `src/Structural/Decorator/ProductDecorator.php`

#### 5. Facade (Фасад)
**Назначение**: Упрощенный интерфейс для сложной подсистемы.

**Пример использования**: Упрощенный API интернет-магазина.

```php
$facade = new ECommerceFacade();
$facade->addToCart('book', $productData);
$order = $facade->placeOrder($customerData, $shippingData);
```

**Файл**: `src/Structural/Facade/ECommerceFacade.php`

#### 6. Flyweight (Приспособленец)
**Назначение**: Экономия памяти через разделение общих данных.

**Пример использования**: Каталог товаров с общими характеристиками.

```php
$catalog = new ProductCatalog();
$catalog->addProduct('T-Shirt 1', 19.99, 'TSH1', 10, 'Black', 'M', 'clothing', 'Nike', 'Cotton');
// Использует общие данные для всех футболок Nike
```

**Файл**: `src/Structural/Flyweight/ProductFlyweight.php`

#### 7. Proxy (Заместитель)
**Назначение**: Контроль доступа к объектам.

**Пример использования**: Ленивая загрузка, кэширование, логирование.

```php
$proxy = new LoggingProductProxy('BOOK001');
$name = $proxy->getName(); // Ленивая загрузка + логирование
```

**Файл**: `src/Structural/Proxy/ProductProxy.php`

### Behavioral Patterns (Поведенческие)

#### 1. Observer (Наблюдатель)
**Назначение**: Уведомления об изменениях состояния.

**Пример использования**: Уведомления о заказах.

```php
$order = new Order('ORD-001');
$order->attach(new EmailNotificationObserver());
$order->attach(new InventoryObserver());
$order->confirm(); // Отправляет уведомления всем наблюдателям
```

**Файл**: `src/Behavioral/Observer/OrderObserver.php`

#### 2. Strategy (Стратегия)
**Назначение**: Выбор алгоритма во время выполнения.

**Пример использования**: Различные стратегии ценообразования.

```php
$pricingContext = new PricingContext(new LoyaltyDiscountStrategy(10));
$finalPrice = $pricingContext->calculatePrice(100.0);
```

**Файл**: `src/Behavioral/Strategy/PricingStrategy.php`

#### 3. Command (Команда)
**Назначение**: Инкапсуляция запросов как объектов.

**Пример использования**: Система заказов с возможностью отмены.

```php
$invoker = new OrderInvoker();
$createOrderCmd = new CreateOrderCommand($orderSystem, 'ORD-001', 'John Doe');
$invoker->executeCommand($createOrderCmd);
$invoker->undoLastCommand(); // Отмена
```

**Файл**: `src/Behavioral/Command/OrderCommand.php`

#### 4. State (Состояние)
**Назначение**: Изменение поведения в зависимости от состояния.

**Пример использования**: Жизненный цикл заказа.

```php
$order = new Order('ORD-001', 'John Doe');
$order->processOrder(); // pending -> confirmed
$order->shipOrder();    // confirmed -> shipped
$order->deliverOrder(); // shipped -> delivered
```

**Файл**: `src/Behavioral/State/OrderState.php`

#### 5. Template Method (Шаблонный метод)
**Назначение**: Определение скелета алгоритма.

**Пример использования**: Генерация отчетов в разных форматах.

```php
$htmlReport = new HTMLReport();
$jsonReport = new JSONReport();
$csvReport = new CSVReport();

$htmlReport->generateReport($data); // HTML формат
$jsonReport->generateReport($data); // JSON формат
```

**Файл**: `src/Behavioral/TemplateMethod/ReportTemplate.php`

#### 6. Chain of Responsibility (Цепочка обязанностей)
**Назначение**: Передача запросов по цепочке обработчиков.

**Пример использования**: Валидация данных.

```php
$validationChain = ValidationChainFactory::createUserRegistrationChain();
$result = $validationChain->handle($userData);
```

**Файл**: `src/Behavioral/ChainOfResponsibility/ValidationChain.php`

#### 7. Iterator (Итератор)
**Назначение**: Последовательный доступ к элементам коллекции.

**Пример использования**: Различные способы обхода каталога товаров.

```php
$iterator = ProductIteratorFactory::createIterator('type', $collection, 'book');
foreach ($iterator as $product) {
    echo $product->getName();
}
```

**Файл**: `src/Behavioral/Iterator/ProductIterator.php`

#### 8. Mediator (Посредник)
**Назначение**: Централизованное взаимодействие объектов.

**Пример использования**: Чат-система.

```php
$mediator = new ChatMediator();
$user1 = new RegularUser('Alice', $mediator);
$user2 = new Moderator('Bob', $mediator);
$mediator->addUser($user1);
$mediator->addUser($user2);
$user1->sendMessage('Hello!'); // Отправляется через медиатор
```

**Файл**: `src/Behavioral/Mediator/ChatMediator.php`

#### 9. Memento (Снимок)
**Назначение**: Сохранение и восстановление состояния.

**Пример использования**: История изменений заказа.

```php
$order = new Order('ORD-001', 'John Doe');
$caretaker = new OrderCaretaker($order);
$caretaker->saveSnapshot('Initial state');
$order->addItem('Laptop', 1, 999.99);
$caretaker->restoreLastSnapshot(); // Восстановление
```

**Файл**: `src/Behavioral/Memento/OrderMemento.php`

#### 10. Visitor (Посетитель)
**Назначение**: Добавление операций без изменения классов.

**Пример использования**: Генерация различных отчетов.

```php
$inventoryVisitor = new InventoryReportVisitor();
$priceVisitor = new PriceReportVisitor();
$jsonVisitor = new JSONReportVisitor();

$product->accept($inventoryVisitor); // Отчет по инвентарю
$product->accept($priceVisitor);     // Отчет по ценам
$product->accept($jsonVisitor);      // JSON отчет
```

**Файл**: `src/Behavioral/Visitor/ReportVisitor.php`

## 🎮 Запуск демонстрации

### Командная строка

```bash
# Запуск полной демонстрации всех паттернов
php examples/DemoRunner.php

# Запуск конкретного паттерна (пример)
php examples/SingletonDemo.php
```

### Веб-интерфейс

```bash
# Запуск встроенного сервера PHP
php -S localhost:8000 -t public

# Открыть в браузере
open http://localhost:8000
```

## 📖 Примеры использования

### Базовый пример

```php
<?php
require_once 'vendor/autoload.php';

use PatternsZone\Creational\Factory\ProductFactory;
use PatternsZone\Creational\Builder\OrderBuilder;

// Создаем продукт
$product = ProductFactory::createProduct('book', [
    'name' => 'PHP Design Patterns',
    'price' => 29.99,
    'description' => 'Complete guide to design patterns',
    'author' => 'John Doe',
    'isbn' => '978-1234567890',
    'pages' => 350
]);

// Создаем заказ
$order = (new OrderBuilder())
    ->setCustomer('John Doe', 'john@example.com', '+1234567890')
    ->addProduct($product, 1)
    ->setShippingAddress('123 Main St', 'New York', '10001', 'USA')
    ->build();

echo "Заказ создан: {$order->getId()}\n";
echo "Сумма: {$order->getTotal()}€\n";
```

### Интегрированный пример

```php
<?php
require_once 'vendor/autoload.php';

use PatternsZone\Structural\Facade\ECommerceFacade;

// Используем фасад для упрощенного взаимодействия
$facade = new ECommerceFacade();

// Добавляем товары в корзину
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

// Оформляем заказ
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
    echo "Заказ оформлен: {$order['order_id']}\n";
    echo "Сумма: {$order['total']}€\n";
}
```

## 🌐 Веб-интерфейс

Проект включает веб-интерфейс для удобного изучения паттернов:

- **Главная страница** - обзор всех паттернов
- **Интерактивные демо** - запуск примеров в браузере
- **Документация** - подробные объяснения
- **Код-примеры** - подсветка синтаксиса

### Запуск веб-интерфейса

```bash
# Используя встроенный сервер PHP
php -S localhost:8000 -t public

# Или с помощью Docker
docker run -p 8000:80 -v $(pwd)/public:/var/www/html php:8.0-apache
```

## 🧪 Тестирование

```bash
# Запуск всех тестов
composer test

# Запуск тестов конкретного паттерна
vendor/bin/phpunit tests/Creational/SingletonTest.php

# Генерация отчета о покрытии
vendor/bin/phpunit --coverage-html coverage/
```

## 🤝 Вклад в проект

Мы приветствуем вклад в развитие проекта! Вот как вы можете помочь:

### Как внести вклад

1. **Fork** репозитория
2. Создайте **feature branch** (`git checkout -b feature/amazing-feature`)
3. **Commit** изменения (`git commit -m 'Add amazing feature'`)
4. **Push** в branch (`git push origin feature/amazing-feature`)
5. Откройте **Pull Request**

### Что можно улучшить

- 📝 **Документация** - улучшение README, добавление примеров
- 🧪 **Тесты** - покрытие тестами, edge cases
- 🎨 **UI/UX** - улучшение веб-интерфейса
- 🚀 **Производительность** - оптимизация кода
- 🌍 **Локализация** - переводы на другие языки
- 📱 **Мобильная версия** - адаптивный дизайн

### Стандарты кода

- Следуйте **PSR-12** стандарту
- Добавляйте **типизацию** где возможно
- Покрывайте код **тестами**
- Документируйте **сложную логику**

## 📄 Лицензия

Этот проект распространяется под лицензией MIT. См. файл [LICENSE](LICENSE) для подробностей.

## 🙏 Благодарности

- **Gang of Four** - за классификацию паттернов
- **PHP Community** - за вдохновение и поддержку
- **Contributors** - за вклад в развитие проекта

## 📞 Контакты

- **Автор**: Patterns Zone Team
- **Email**: info@patterns-zone.com
- **GitHub**: [@patterns-zone](https://github.com/patterns-zone)
- **Website**: [patterns-zone.com](https://patterns-zone.com)

---

⭐ **Если проект был полезен, поставьте звезду!** ⭐



