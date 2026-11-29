<?php

declare(strict_types=1);

namespace PatternsZone\Creational\AbstractFactory\Gateways;

/**
 * Abstract Payment Gateway.
 */
abstract class PaymentGateway
{
    abstract public function processPayment(float $amount, array $details): PaymentResult;

    abstract public function refundPayment(string $transactionId, float $amount): PaymentResult;

    abstract public function getGatewayName(): string;
}

/**
 * Stripe Gateway Implementation.
 */
class StripeGateway extends PaymentGateway
{
    public function processPayment(float $amount, array $details): PaymentResult
    {
        // Симуляция обработки платежа через Stripe
        $transactionId = 'stripe_' . uniqid('', true);

        return new PaymentResult(
            $transactionId,
            true,
            'Payment processed successfully via Stripe',
            $amount,
        );
    }

    public function refundPayment(string $transactionId, float $amount): PaymentResult
    {
        return new PaymentResult(
            $transactionId . '_refund',
            true,
            'Refund processed successfully via Stripe',
            $amount,
        );
    }

    public function getGatewayName(): string
    {
        return 'Stripe';
    }
}

/**
 * PayPal Gateway Implementation.
 */
class PayPalGateway extends PaymentGateway
{
    public function processPayment(float $amount, array $details): PaymentResult
    {
        $transactionId = 'paypal_' . uniqid('', true);

        return new PaymentResult(
            $transactionId,
            true,
            'Payment processed successfully via PayPal',
            $amount,
        );
    }

    public function refundPayment(string $transactionId, float $amount): PaymentResult
    {
        return new PaymentResult(
            $transactionId . '_refund',
            true,
            'Refund processed successfully via PayPal',
            $amount,
        );
    }

    public function getGatewayName(): string
    {
        return 'PayPal';
    }
}

/**
 * Bank Transfer Gateway Implementation.
 */
class BankTransferGateway extends PaymentGateway
{
    public function processPayment(float $amount, array $details): PaymentResult
    {
        $transactionId = 'bank_' . uniqid('', true);

        return new PaymentResult(
            $transactionId,
            true,
            'Bank transfer initiated successfully',
            $amount,
        );
    }

    public function refundPayment(string $transactionId, float $amount): PaymentResult
    {
        return new PaymentResult(
            $transactionId . '_refund',
            true,
            'Bank transfer refund initiated successfully',
            $amount,
        );
    }

    public function getGatewayName(): string
    {
        return 'Bank Transfer';
    }
}

/**
 * Payment Result Value Object.
 */
class PaymentResult
{
    private string $transactionId;

    private bool $success;

    private string $message;

    private float $amount;

    public function __construct(string $transactionId, bool $success, string $message, float $amount)
    {
        $this->transactionId = $transactionId;
        $this->success = $success;
        $this->message = $message;
        $this->amount = $amount;
    }

    public function getTransactionId(): string
    {
        return $this->transactionId;
    }

    public function isSuccess(): bool
    {
        return $this->success;
    }

    public function getMessage(): string
    {
        return $this->message;
    }

    public function getAmount(): float
    {
        return $this->amount;
    }
}
