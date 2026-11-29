<?php

declare(strict_types=1);

namespace PatternsZone\Structural\Adapter;

/**
 * Adapter Pattern - Email Service Adapter.
 *
 * Адаптирует различные внешние email-сервисы к единому интерфейсу.
 * Позволяет легко переключаться между разными провайдерами.
 */

// Интерфейс, который ожидает наше приложение
interface EmailServiceInterface
{
    public function sendEmail(string $to, string $subject, string $body): bool;

    public function sendBulkEmail(array $recipients, string $subject, string $body): array;
}

// Внешний сервис SendGrid (который мы хотим адаптировать)
class SendGridService
{
    public function send(string $recipient, string $subject, string $content): array
    {
        // Симуляция отправки через SendGrid API
        return [
            'success' => true,
            'message_id' => 'sg_' . uniqid('', true),
            'status' => 'sent',
        ];
    }

    public function sendMultiple(array $recipients, string $subject, string $content): array
    {
        $results = [];
        foreach ($recipients as $recipient) {
            $results[] = $this->send($recipient, $subject, $content);
        }

        return $results;
    }
}

// Внешний сервис Mailgun
class MailgunService
{
    public function sendMessage(string $to, string $subject, string $text): bool
    {
        // Симуляция отправки через Mailgun API
        return true;
    }

    public function sendBulkMessages(array $to, string $subject, string $text): array
    {
        $results = [];
        foreach ($to as $recipient) {
            $results[] = $this->sendMessage($recipient, $subject, $text);
        }

        return $results;
    }
}

// Адаптер для SendGrid
class SendGridAdapter implements EmailServiceInterface
{
    private SendGridService $sendGridService;

    public function __construct(SendGridService $sendGridService)
    {
        $this->sendGridService = $sendGridService;
    }

    public function sendEmail(string $to, string $subject, string $body): bool
    {
        $result = $this->sendGridService->send($to, $subject, $body);

        return $result['success'] ?? false;
    }

    public function sendBulkEmail(array $recipients, string $subject, string $body): array
    {
        $results = $this->sendGridService->sendMultiple($recipients, $subject, $body);

        return array_map(fn ($result) => $result['success'] ?? false, $results);
    }
}

// Адаптер для Mailgun
class MailgunAdapter implements EmailServiceInterface
{
    private MailgunService $mailgunService;

    public function __construct(MailgunService $mailgunService)
    {
        $this->mailgunService = $mailgunService;
    }

    public function sendEmail(string $to, string $subject, string $body): bool
    {
        return $this->mailgunService->sendMessage($to, $subject, $body);
    }

    public function sendBulkEmail(array $recipients, string $subject, string $body): array
    {
        return $this->mailgunService->sendBulkMessages($recipients, $subject, $body);
    }
}

// Фабрика для создания адаптеров
class EmailServiceFactory
{
    public static function createAdapter(string $service): EmailServiceInterface
    {
        return match ($service) {
            'sendgrid' => new SendGridAdapter(new SendGridService()),
            'mailgun' => new MailgunAdapter(new MailgunService()),
            default => throw new \InvalidArgumentException("Unknown email service: {$service}")
        };
    }
}
