<?php

namespace PatternsZone\Creational\AbstractFactory\Loggers;

/**
 * Abstract Payment Logger
 */
abstract class PaymentLogger
{
    abstract public function logPayment(string $transactionId, array $data): void;
    abstract public function logRefund(string $transactionId, array $data): void;
    abstract public function getLogFormat(): string;
}

/**
 * Stripe Logger
 */
class StripeLogger extends PaymentLogger
{
    public function logPayment(string $transactionId, array $data): void
    {
        $logEntry = [
            'timestamp' => date('Y-m-d H:i:s'),
            'gateway' => 'Stripe',
            'transaction_id' => $transactionId,
            'action' => 'payment',
            'data' => $this->sanitizeData($data)
        ];
        
        $this->writeLog($logEntry);
    }

    public function logRefund(string $transactionId, array $data): void
    {
        $logEntry = [
            'timestamp' => date('Y-m-d H:i:s'),
            'gateway' => 'Stripe',
            'transaction_id' => $transactionId,
            'action' => 'refund',
            'data' => $this->sanitizeData($data)
        ];
        
        $this->writeLog($logEntry);
    }

    public function getLogFormat(): string
    {
        return 'JSON';
    }

    private function sanitizeData(array $data): array
    {
        // Удаляем чувствительные данные для Stripe
        $sanitized = $data;
        unset($sanitized['card_number'], $sanitized['cvv']);
        
        if (isset($sanitized['card_number'])) {
            $sanitized['card_number'] = '****' . substr($data['card_number'], -4);
        }
        
        return $sanitized;
    }

    private function writeLog(array $logEntry): void
    {
        // В реальном приложении здесь была бы запись в файл или базу данных
        error_log('Stripe Payment Log: ' . json_encode($logEntry));
    }
}

/**
 * PayPal Logger
 */
class PayPalLogger extends PaymentLogger
{
    public function logPayment(string $transactionId, array $data): void
    {
        $logEntry = [
            'timestamp' => date('Y-m-d H:i:s'),
            'gateway' => 'PayPal',
            'transaction_id' => $transactionId,
            'action' => 'payment',
            'data' => $this->sanitizeData($data)
        ];
        
        $this->writeLog($logEntry);
    }

    public function logRefund(string $transactionId, array $data): void
    {
        $logEntry = [
            'timestamp' => date('Y-m-d H:i:s'),
            'gateway' => 'PayPal',
            'transaction_id' => $transactionId,
            'action' => 'refund',
            'data' => $this->sanitizeData($data)
        ];
        
        $this->writeLog($logEntry);
    }

    public function getLogFormat(): string
    {
        return 'XML';
    }

    private function sanitizeData(array $data): array
    {
        // Удаляем чувствительные данные для PayPal
        $sanitized = $data;
        unset($sanitized['password']);
        
        if (isset($sanitized['email'])) {
            $parts = explode('@', $data['email']);
            $sanitized['email'] = substr($parts[0], 0, 2) . '***@' . $parts[1];
        }
        
        return $sanitized;
    }

    private function writeLog(array $logEntry): void
    {
        // В реальном приложении здесь была бы запись в файл или базу данных
        error_log('PayPal Payment Log: ' . json_encode($logEntry));
    }
}

/**
 * Bank Transfer Logger
 */
class BankTransferLogger extends PaymentLogger
{
    public function logPayment(string $transactionId, array $data): void
    {
        $logEntry = [
            'timestamp' => date('Y-m-d H:i:s'),
            'gateway' => 'Bank Transfer',
            'transaction_id' => $transactionId,
            'action' => 'payment',
            'data' => $this->sanitizeData($data)
        ];
        
        $this->writeLog($logEntry);
    }

    public function logRefund(string $transactionId, array $data): void
    {
        $logEntry = [
            'timestamp' => date('Y-m-d H:i:s'),
            'gateway' => 'Bank Transfer',
            'transaction_id' => $transactionId,
            'action' => 'refund',
            'data' => $this->sanitizeData($data)
        ];
        
        $this->writeLog($logEntry);
    }

    public function getLogFormat(): string
    {
        return 'CSV';
    }

    private function sanitizeData(array $data): array
    {
        // Удаляем чувствительные данные для банковского перевода
        $sanitized = $data;
        
        if (isset($sanitized['account_number'])) {
            $sanitized['account_number'] = '****' . substr($data['account_number'], -4);
        }
        
        return $sanitized;
    }

    private function writeLog(array $logEntry): void
    {
        // В реальном приложении здесь была бы запись в файл или базу данных
        error_log('Bank Transfer Payment Log: ' . json_encode($logEntry));
    }
}



