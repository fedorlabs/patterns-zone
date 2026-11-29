<?php

declare(strict_types=1);

namespace PatternsZone\Structural\Facade;

use PatternsZone\Creational\Builder\OrderBuilder;
use PatternsZone\Creational\Factory\ProductFactory;
use PatternsZone\Creational\Singleton\DatabaseConnection;
use PatternsZone\Structural\Adapter\EmailServiceFactory;
use PatternsZone\Structural\Bridge\NotificationFactory;

/**
 * Facade Pattern - E-Commerce Facade.
 *
 * Provides a simplified interface to the complex e-commerce subsystem.
 * Hides the complexity of interaction between components.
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
     * Simplified method for adding a product to the cart.
     */
    public function addToCart(string $productType, array $productData, int $quantity = 1): bool
    {
        try {
            $product = ProductFactory::createProduct($productType, $productData);
            $product->setStock(100); // Simulated stock availability

            $this->cart[] = [
                'product' => $product,
                'quantity' => $quantity,
            ];

            return true;
        } catch (\Exception $e) {
            error_log('Error adding product to cart: ' . $e->getMessage());

            return false;
        }
    }

    /**
     * Simplified checkout method.
     */
    public function placeOrder(array $customerData, array $shippingData, string $paymentMethod = 'stripe'): array
    {
        try {
            // Create the order with the Builder
            $orderBuilder = new OrderBuilder();
            $order = $orderBuilder
                ->setCustomer($customerData['name'], $customerData['email'], $customerData['phone'])
                ->setShippingAddress(
                    $shippingData['address'],
                    $shippingData['city'],
                    $shippingData['postal_code'],
                    $shippingData['country'],
                )
                ->setPaymentMethod($paymentMethod, [])
                ->setShippingMethod('standard', 9.99)
                ->build();

            // Add products from the cart
            foreach ($this->cart as $item) {
                $order->addProduct($item['product'], $item['quantity']);
            }

            // Process the payment
            $paymentResult = $this->processPayment($order->getTotal(), $paymentMethod);

            if ($paymentResult['success']) {
                // Send notifications
                $this->sendOrderNotifications($customerData['email'], $order);

                // Clear the cart
                $this->cart = [];

                return [
                    'success' => true,
                    'order_id' => $order->getId(),
                    'total' => $order->getTotal(),
                    'payment_transaction_id' => $paymentResult['transaction_id'],
                ];
            }

            return [
                'success' => false,
                'error' => 'Payment failed',
            ];
        } catch (\Exception $e) {
            return [
                'success' => false,
                'error' => $e->getMessage(),
            ];
        }
    }

    /**
     * Simplified product search method.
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
                        'description' => $product->getDescription(),
                    ];
                }
            }
        }

        return $results;
    }

    /**
     * Get cart contents.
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
                'total' => $itemTotal,
            ];

            $total += $itemTotal;
        }

        return [
            'items' => $cartData,
            'total' => $total,
            'item_count' => \count($this->cart),
        ];
    }

    /**
     * Clear the cart.
     */
    public function clearCart(): void
    {
        $this->cart = [];
    }

    /**
     * Get available product categories.
     */
    public function getCategories(): array
    {
        return ProductFactory::getSupportedTypes();
    }

    private function processPayment(float $amount, string $paymentMethod): array
    {
        // Simulated payment processing
        return [
            'success' => true,
            'transaction_id' => uniqid('txn_', true),
            'amount' => $amount,
            'method' => $paymentMethod,
        ];
    }

    private function sendOrderNotifications(string $email, array $order): void
    {
        try {
            // Send email notification
            $emailService = EmailServiceFactory::createAdapter('sendgrid');
            $emailService->sendEmail(
                $email,
                'Order confirmed',
                "Your order #{$order->getId()} for {$order->getTotal()}€ has been placed successfully.",
            );

            // Send push notification
            $pushChannel = NotificationFactory::createChannel('push');
            $orderNotification = NotificationFactory::createNotification('order', $pushChannel);
            $orderNotification->send($email, "Order #{$order->getId()} confirmed");
        } catch (\Exception $e) {
            error_log('Error sending notifications: ' . $e->getMessage());
        }
    }

    private function initializeProducts(): void
    {
        // Initialize a few products for the demo
        $this->products = [
            ProductFactory::createProduct('book', [
                'name' => 'PHP Design Patterns',
                'price' => 29.99,
                'description' => 'Complete guide to design patterns in PHP',
                'author' => 'John Doe',
                'isbn' => '978-1234567890',
                'pages' => 350,
            ]),
            ProductFactory::createProduct('electronics', [
                'name' => 'MacBook Pro',
                'price' => 1999.99,
                'description' => 'Professional laptop for developers',
                'brand' => 'Apple',
                'model' => 'M2 Pro',
                'warranty' => 24,
            ]),
            ProductFactory::createProduct('clothing', [
                'name' => 'Logo T-Shirt',
                'price' => 19.99,
                'description' => 'Comfortable cotton T-shirt',
                'size' => 'M',
                'color' => 'Black',
                'material' => '100% cotton',
            ]),
        ];
    }
}
