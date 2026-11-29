<?php

declare(strict_types=1);

namespace PatternsZone\Creational\AbstractFactory\Validators;

/**
 * Abstract Payment Validator.
 */
abstract class PaymentValidator
{
    abstract public function validatePaymentData(array $data): ValidationResult;

    abstract public function validateRefundData(array $data): ValidationResult;
}

/**
 * Stripe Validator.
 */
class StripeValidator extends PaymentValidator
{
    public function validatePaymentData(array $data): ValidationResult
    {
        $errors = [];

        if (!isset($data['card_number']) || !\is_string($data['card_number']) || !$this->isValidCardNumber($data['card_number'])) {
            $errors[] = 'Invalid card number';
        }

        if (!isset($data['expiry_date']) || !\is_string($data['expiry_date']) || !$this->isValidExpiryDate($data['expiry_date'])) {
            $errors[] = 'Invalid expiry date';
        }

        if (!isset($data['cvv']) || !\is_string($data['cvv']) || !$this->isValidCvv($data['cvv'])) {
            $errors[] = 'Invalid CVV';
        }

        return new ValidationResult(empty($errors), $errors);
    }

    public function validateRefundData(array $data): ValidationResult
    {
        $errors = [];

        if (!isset($data['transaction_id']) || empty($data['transaction_id'])) {
            $errors[] = 'Transaction ID is required';
        }

        if (!isset($data['amount']) || $data['amount'] <= 0) {
            $errors[] = 'Invalid refund amount';
        }

        return new ValidationResult(empty($errors), $errors);
    }

    private function isValidCardNumber(string $cardNumber): bool
    {
        return preg_match('/^\d{16}$/', str_replace(' ', '', $cardNumber)) === 1;
    }

    private function isValidExpiryDate(string $expiryDate): bool
    {
        return preg_match('/^\d{2}\/\d{2}$/', $expiryDate) === 1;
    }

    private function isValidCvv(string $cvv): bool
    {
        return preg_match('/^\d{3,4}$/', $cvv) === 1;
    }
}

/**
 * PayPal Validator.
 */
class PayPalValidator extends PaymentValidator
{
    public function validatePaymentData(array $data): ValidationResult
    {
        $errors = [];

        if (!isset($data['email']) || !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Invalid PayPal email';
        }

        if (!isset($data['password']) || !\is_string($data['password']) || \strlen($data['password']) < 6) {
            $errors[] = 'Invalid PayPal password';
        }

        return new ValidationResult(empty($errors), $errors);
    }

    public function validateRefundData(array $data): ValidationResult
    {
        $errors = [];

        if (!isset($data['transaction_id']) || empty($data['transaction_id'])) {
            $errors[] = 'Transaction ID is required';
        }

        return new ValidationResult(empty($errors), $errors);
    }
}

/**
 * Bank Transfer Validator.
 */
class BankTransferValidator extends PaymentValidator
{
    public function validatePaymentData(array $data): ValidationResult
    {
        $errors = [];

        if (!isset($data['account_number']) || !\is_string($data['account_number']) || !$this->isValidAccountNumber($data['account_number'])) {
            $errors[] = 'Invalid account number';
        }

        if (!isset($data['routing_number']) || !\is_string($data['routing_number']) || !$this->isValidRoutingNumber($data['routing_number'])) {
            $errors[] = 'Invalid routing number';
        }

        return new ValidationResult(empty($errors), $errors);
    }

    public function validateRefundData(array $data): ValidationResult
    {
        $errors = [];

        if (!isset($data['transaction_id']) || empty($data['transaction_id'])) {
            $errors[] = 'Transaction ID is required';
        }

        return new ValidationResult(empty($errors), $errors);
    }

    private function isValidAccountNumber(string $accountNumber): bool
    {
        return preg_match('/^\d{8,12}$/', $accountNumber) === 1;
    }

    private function isValidRoutingNumber(string $routingNumber): bool
    {
        return preg_match('/^\d{9}$/', $routingNumber) === 1;
    }
}

/**
 * Validation Result Value Object.
 */
class ValidationResult
{
    private bool $isValid;

    /** @var array<string> */
    private array $errors;

    /**
     * @param array<string> $errors
     */
    public function __construct(bool $isValid, array $errors = [])
    {
        $this->isValid = $isValid;
        $this->errors = $errors;
    }

    public function isValid(): bool
    {
        return $this->isValid;
    }

    /**
     * @return array<string>
     */
    public function getErrors(): array
    {
        return $this->errors;
    }

    public function getFirstError(): ?string
    {
        return $this->errors[0] ?? null;
    }
}
