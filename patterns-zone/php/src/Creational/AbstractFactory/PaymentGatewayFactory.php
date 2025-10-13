<?php

namespace PatternsZone\Creational\AbstractFactory;

use PatternsZone\Creational\AbstractFactory\Gateways\PaymentGateway;
use PatternsZone\Creational\AbstractFactory\Gateways\StripeGateway;
use PatternsZone\Creational\AbstractFactory\Gateways\PayPalGateway;
use PatternsZone\Creational\AbstractFactory\Gateways\BankTransferGateway;

/**
 * Abstract Factory Pattern - Payment Gateway Factory
 * 
 * Создает семейства связанных объектов для различных платежных систем.
 * Каждая фабрика создает полный набор объектов для конкретной платежной системы.
 */
abstract class PaymentGatewayFactory
{
    abstract public function createGateway(): PaymentGateway;
    abstract public function createValidator(): PaymentValidator;
    abstract public function createLogger(): PaymentLogger;

    public static function createFactory(string $type): PaymentGatewayFactory
    {
        return match ($type) {
            'stripe' => new StripeGatewayFactory(),
            'paypal' => new PayPalGatewayFactory(),
            'bank' => new BankTransferGatewayFactory(),
            default => throw new \InvalidArgumentException("Unknown payment gateway type: {$type}")
        };
    }
}

/**
 * Stripe Gateway Factory
 */
class StripeGatewayFactory extends PaymentGatewayFactory
{
    public function createGateway(): PaymentGateway
    {
        return new StripeGateway();
    }

    public function createValidator(): PaymentValidator
    {
        return new StripeValidator();
    }

    public function createLogger(): PaymentLogger
    {
        return new StripeLogger();
    }
}

/**
 * PayPal Gateway Factory
 */
class PayPalGatewayFactory extends PaymentGatewayFactory
{
    public function createGateway(): PaymentGateway
    {
        return new PayPalGateway();
    }

    public function createValidator(): PaymentValidator
    {
        return new PayPalValidator();
    }

    public function createLogger(): PaymentLogger
    {
        return new PayPalLogger();
    }
}

/**
 * Bank Transfer Gateway Factory
 */
class BankTransferGatewayFactory extends PaymentGatewayFactory
{
    public function createGateway(): PaymentGateway
    {
        return new BankTransferGateway();
    }

    public function createValidator(): PaymentValidator
    {
        return new BankTransferValidator();
    }

    public function createLogger(): PaymentLogger
    {
        return new BankTransferLogger();
    }
}



