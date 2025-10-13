<?php

namespace PatternsZone\Structural\Facade;

use PatternsZone\Creational\Singleton\DatabaseConnection;
use PatternsZone\Creational\Factory\ProductFactory;
use PatternsZone\Creational\Builder\OrderBuilder;
use PatternsZone\Structural\Adapter\EmailServiceFactory;
use PatternsZone\Structural\Bridge\NotificationFactory;

/**
 * Facade Pattern - E-Commerce Facade
 * 
 * Предоставляет упрощенный интерфейс для сложной подсистемы интернет-магазина.
 * Скрывает сложность взаимодействия между различными компонентами.
 */
class ECommerceFacade
{
    private DatabaseConnection $database;
    private array $cart = [];
    private array $products = [];

    public function __construct()
    {
        $this->database = DatabaseConnection::getInstance();
        $this->initializeProducts();
    }

    /**
     * Упрощенный метод для добавления товара в корзину
     */
    public function addToCart(string $productType, array $productData, int $quantity = 1): bool
    {
        try {
            $product = ProductFactory::createProduct($productType, $productData);
            $product->setStock(100); // Симуляция наличия товара

            $this->cart[] = [
                'product' => $product,
                'quantity' => $quantity
            ];

            return true;
        } catch (\Exception $e) {
            error_log("Error adding product to cart: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Упрощенный метод для оформления заказа
     */
    public function placeOrder(array $customerData, array $shippingData, string $paymentMethod = 'stripe'): array
    {
        try {
            // Создаем заказ с помощью Builder
            $orderBuilder = new OrderBuilder();
            $order = $orderBuilder
                ->setCustomer($customerData['name'], $customerData['email'], $customerData['phone'])
                ->setShippingAddress(
                    $shippingData['address'],
                    $shippingData['city'],
                    $shippingData['postal_code'],
                    $shippingData['country']
                )
                ->setPaymentMethod($paymentMethod, [])
                ->setShippingMethod('standard', 9.99)
                ->build();

            // Добавляем товары из корзины
            foreach ($this->cart as $item) {
                $order->addProduct($item['product'], $item['quantity']);
            }

            // Обрабатываем платеж
            $paymentResult = $this->processPayment($order->getTotal(), $paymentMethod);

            if ($paymentResult['success']) {
                // Отправляем уведомления
                $this->sendOrderNotifications($customerData['email'], $order);

                // Очищаем корзину
                $this->cart = [];

                return [
                    'success' => true,
                    'order_id' => $order->getId(),
                    'total' => $order->getTotal(),
                    'payment_transaction_id' => $paymentResult['transaction_id']
                ];
            } else {
                return [
                    'success' => false,
                    'error' => 'Payment failed'
                ];
            }
        } catch (\Exception $e) {
            return [
                'success' => false,
                'error' => $e->getMessage()
            ];
        }
    }

    /**
     * Упрощенный метод для поиска товаров
     */
    public function searchProducts(string $query, string $category = ''): array
    {
        $results = [];
        
        foreach ($this->products as $product) {
            if (empty($category) || $product->getType() === $category) {
                if (stripos($product->getName(), $query) !== false || 
                    stripos($product->getDescription(), $query) !== false) {
                    $results[] = [
                        'name' => $product->getName(),
                        'price' => $product->getPrice(),
                        'type' => $product->getType(),
                        'description' => $product->getDescription()
                    ];
                }
            }
        }

        return $results;
    }

    /**
     * Получить содержимое корзины
     */
    public function getCart(): array
    {
        $cartData = [];
        $total = 0;

        foreach ($this->cart as $item) {
            $product = $item['product'];
            $quantity = $item['quantity'];
            $itemTotal = $product->getPrice() * $quantity;
            
            $cartData[] = [
                'name' => $product->getName(),
                'price' => $product->getPrice(),
                'quantity' => $quantity,
                'total' => $itemTotal
            ];
            
            $total += $itemTotal;
        }

        return [
            'items' => $cartData,
            'total' => $total,
            'item_count' => count($this->cart)
        ];
    }

    /**
     * Очистить корзину
     */
    public function clearCart(): void
    {
        $this->cart = [];
    }

    /**
     * Получить доступные категории товаров
     */
    public function getCategories(): array
    {
        return ProductFactory::getSupportedTypes();
    }

    private function processPayment(float $amount, string $paymentMethod): array
    {
        // Симуляция обработки платежа
        return [
            'success' => true,
            'transaction_id' => uniqid('txn_'),
            'amount' => $amount,
            'method' => $paymentMethod
        ];
    }

    private function sendOrderNotifications(string $email, $order): void
    {
        try {
            // Отправляем email уведомление
            $emailService = EmailServiceFactory::createAdapter('sendgrid');
            $emailService->sendEmail(
                $email,
                'Заказ подтвержден',
                "Ваш заказ #{$order->getId()} на сумму {$order->getTotal()}€ успешно оформлен."
            );

            // Отправляем push уведомление
            $pushChannel = NotificationFactory::createChannel('push');
            $orderNotification = NotificationFactory::createNotification('order', $pushChannel);
            $orderNotification->send($email, "Заказ #{$order->getId()} подтвержден");

        } catch (\Exception $e) {
            error_log("Error sending notifications: " . $e->getMessage());
        }
    }

    private function initializeProducts(): void
    {
        // Инициализируем несколько товаров для демонстрации
        $this->products = [
            ProductFactory::createProduct('book', [
                'name' => 'PHP Design Patterns',
                'price' => 29.99,
                'description' => 'Полное руководство по паттернам проектирования в PHP',
                'author' => 'John Doe',
                'isbn' => '978-1234567890',
                'pages' => 350
            ]),
            ProductFactory::createProduct('electronics', [
                'name' => 'MacBook Pro',
                'price' => 1999.99,
                'description' => 'Профессиональный ноутбук для разработчиков',
                'brand' => 'Apple',
                'model' => 'M2 Pro',
                'warranty' => 24
            ]),
            ProductFactory::createProduct('clothing', [
                'name' => 'Футболка с логотипом',
                'price' => 19.99,
                'description' => 'Удобная хлопковая футболка',
                'size' => 'M',
                'color' => 'Черная',
                'material' => '100% хлопок'
            ])
        ];
    }
}



