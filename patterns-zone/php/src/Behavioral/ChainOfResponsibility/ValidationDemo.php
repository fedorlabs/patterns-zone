<?php

declare(strict_types=1);

namespace PatternsZone\Behavioral\ChainOfResponsibility;

class ValidationDemo
{
    public function demonstrateValidation(): void
    {
        echo "=== ДЕМОНСТРАЦИЯ ЦЕПОЧКИ ОТВЕТСТВЕННОСТИ ===\n\n";

        // Тестовые данные
        $testData = [
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'password' => 'Password123!',
            'age' => 25,
            'phone' => '+1234567890',
            'address' => '123 Main Street, City, Country',
            'credit_card' => '4532015112830366',
        ];

        // Валидация регистрации пользователя
        echo "--- User Registration Validation ---\n";
        $userChain = ValidationChainFactory::createUserRegistrationChain();
        $userResult = $userChain->handle($testData);
        $this->displayResult($userResult);

        // Валидация заказа
        echo "\n--- Order Validation ---\n";
        $orderChain = ValidationChainFactory::createOrderValidationChain();
        $orderResult = $orderChain->handle($testData);
        $this->displayResult($orderResult);

        // Валидация платежа
        echo "\n--- Payment Validation ---\n";
        $paymentChain = ValidationChainFactory::createPaymentValidationChain();
        $paymentResult = $paymentChain->handle($testData);
        $this->displayResult($paymentResult);
    }

    private function displayResult(ValidationResult $result): void
    {
        if ($result->isValid()) {
            echo "✅ Validation passed\n";
        } else {
            echo "❌ Validation failed\n";
        }

        if (!empty($result->getErrors())) {
            echo "Errors:\n";
            foreach ($result->getErrors() as $error) {
                echo "  - {$error}\n";
            }
        }

        if (!empty($result->getWarnings())) {
            echo "Warnings:\n";
            foreach ($result->getWarnings() as $warning) {
                echo "  - {$warning}\n";
            }
        }
    }
}
