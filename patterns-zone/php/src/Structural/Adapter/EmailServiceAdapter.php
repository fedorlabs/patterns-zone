<?php

declare(strict_types=1);

namespace PatternsZone\Structural\Adapter;

/**
 * Adapter Pattern - Email Service Adapter.
 *
 * Adapts various external email services to a unified interface.
 * Makes it easy to switch between providers.
 */

// Interface expected by our application
interface EmailServiceInterface
{
    public function sendEmail(string $to, string $subject, string $body): bool;

    /**
     * @param array<string> $recipients
     *
     * @return array<bool>
     */
    public function sendBulkEmail(array $recipients, string $subject, string $body): array;
}

// External SendGrid service (the one we adapt)
class SendGridService
{
    /**
     * @return array{success: bool, message_id: string, status: string}
     */
    public function send(string $recipient, string $subject, string $content): array
    {
        // Simulated SendGrid API sending
        return [
            'success' => true,
            'message_id' => 'sg_' . uniqid('', true),
            'status' => 'sent',
        ];
    }

    /**
     * @param array<string> $recipients
     *
     * @return array<array{success: bool, message_id: string, status: string}>
     */
    public function sendMultiple(array $recipients, string $subject, string $content): array
    {
        $results = [];
        foreach ($recipients as $recipient) {
            $results[] = $this->send($recipient, $subject, $content);
        }

        return $results;
    }
}

// External Mailgun service
class MailgunService
{
    public function sendMessage(string $to, string $subject, string $text): bool
    {
        // Simulated Mailgun API sending
        return true;
    }

    /**
     * @param array<string> $to
     *
     * @return array<bool>
     */
    public function sendBulkMessages(array $to, string $subject, string $text): array
    {
        $results = [];
        foreach ($to as $recipient) {
            $results[] = $this->sendMessage($recipient, $subject, $text);
        }

        return $results;
    }
}

// SendGrid adapter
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

        return $result['success'];
    }

    /**
     * @param array<string> $recipients
     *
     * @return array<bool>
     */
    public function sendBulkEmail(array $recipients, string $subject, string $body): array
    {
        $results = $this->sendGridService->sendMultiple($recipients, $subject, $body);

        return array_map(fn ($result) => $result['success'], $results);
    }
}

// Mailgun adapter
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

    /**
     * @param array<string> $recipients
     *
     * @return array<bool>
     */
    public function sendBulkEmail(array $recipients, string $subject, string $body): array
    {
        return $this->mailgunService->sendBulkMessages($recipients, $subject, $body);
    }
}

// Adapter factory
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
