<?php

declare(strict_types=1);

namespace PatternsZone\Structural\Bridge;

/**
 * Bridge Pattern - Notification System.
 *
 * Separates the abstraction (notification types) from the implementation (delivery channels).
 * Lets notification types and delivery methods evolve independently.
 */

// Abstraction - notification types
abstract class Notification
{
    protected NotificationChannel $channel;

    public function __construct(NotificationChannel $channel)
    {
        $this->channel = $channel;
    }

    abstract public function send(string $recipient, string $message): bool;

    abstract public function getNotificationType(): string;
}

// Concrete notification types
class OrderNotification extends Notification
{
    public function send(string $recipient, string $message): bool
    {
        $formattedMessage = '[ORDER] ' . $message;

        return $this->channel->send($recipient, $formattedMessage);
    }

    public function getNotificationType(): string
    {
        return 'order';
    }
}

class PaymentNotification extends Notification
{
    public function send(string $recipient, string $message): bool
    {
        $formattedMessage = '[PAYMENT] ' . $message;

        return $this->channel->send($recipient, $formattedMessage);
    }

    public function getNotificationType(): string
    {
        return 'payment';
    }
}

class ShippingNotification extends Notification
{
    public function send(string $recipient, string $message): bool
    {
        $formattedMessage = '[SHIPPING] ' . $message;

        return $this->channel->send($recipient, $formattedMessage);
    }

    public function getNotificationType(): string
    {
        return 'shipping';
    }
}

// Delivery channel interface (implementation)
interface NotificationChannel
{
    public function send(string $recipient, string $message): bool;

    public function getChannelName(): string;
}

// Concrete channel implementations
class EmailChannel implements NotificationChannel
{
    public function send(string $recipient, string $message): bool
    {
        // Simulated email sending
        echo "Sending email to {$recipient}: {$message}\n";

        return true;
    }

    public function getChannelName(): string
    {
        return 'email';
    }
}

class SMSChannel implements NotificationChannel
{
    public function send(string $recipient, string $message): bool
    {
        // Simulated SMS sending
        echo "Sending SMS to {$recipient}: {$message}\n";

        return true;
    }

    public function getChannelName(): string
    {
        return 'sms';
    }
}

class PushChannel implements NotificationChannel
{
    public function send(string $recipient, string $message): bool
    {
        // Simulated push notification
        echo "Sending push notification to {$recipient}: {$message}\n";

        return true;
    }

    public function getChannelName(): string
    {
        return 'push';
    }
}

class SlackChannel implements NotificationChannel
{
    public function send(string $recipient, string $message): bool
    {
        // Simulated Slack sending
        echo "Sending Slack message to {$recipient}: {$message}\n";

        return true;
    }

    public function getChannelName(): string
    {
        return 'slack';
    }
}

// Notification factory
class NotificationFactory
{
    public static function createNotification(string $type, NotificationChannel $channel): Notification
    {
        return match ($type) {
            'order' => new OrderNotification($channel),
            'payment' => new PaymentNotification($channel),
            'shipping' => new ShippingNotification($channel),
            default => throw new \InvalidArgumentException("Unknown notification type: {$type}")
        };
    }

    public static function createChannel(string $channelType): NotificationChannel
    {
        return match ($channelType) {
            'email' => new EmailChannel(),
            'sms' => new SMSChannel(),
            'push' => new PushChannel(),
            'slack' => new SlackChannel(),
            default => throw new \InvalidArgumentException("Unknown channel type: {$channelType}")
        };
    }
}
