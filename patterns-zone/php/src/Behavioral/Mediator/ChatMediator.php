<?php

declare(strict_types=1);

namespace PatternsZone\Behavioral\Mediator;

/**
 * Mediator Pattern - Chat Mediator.
 *
 * Defines an object that encapsulates how a set of objects interact.
 * Reduces coupling by avoiding direct references between objects.
 */

// Mediator interface
/**
 * @phpstan-type MessageData array{id: string, sender: string, recipient: string|null, message: string, timestamp: \DateTime, type: string}
 */
interface ChatMediatorInterface
{
    public function sendMessage(string $message, User $sender, ?string $recipient = null): void;

    public function addUser(User $user): void;

    public function removeUser(User $user): void;

    public function broadcastMessage(string $message, User $sender): void;

    /**
     * @return array<string, User>
     */
    public function getUsers(): array;

    /**
     * @phpstan-return array<MessageData>
     */
    public function getMessageHistory(): array;
}

// User interface
interface UserInterface
{
    public function sendMessage(string $message, ?string $recipient = null): void;

    public function receiveMessage(string $message, User $sender): void;

    public function getName(): string;

    public function getId(): string;
}

// Concrete mediator - chat system
/**
 * @phpstan-import-type MessageData from ChatMediatorInterface
 */
class ChatMediator implements ChatMediatorInterface
{
    /** @var array<string, User> */
    private array $users = [];

    /** @phpstan-var array<MessageData> */
    private array $messageHistory = [];

    public function sendMessage(string $message, User $sender, ?string $recipient = null): void
    {
        $messageData = [
            'id' => uniqid('msg_', true),
            'sender' => $sender->getName(),
            'recipient' => $recipient,
            'message' => $message,
            'timestamp' => new \DateTime(),
            'type' => $recipient ? 'private' : 'broadcast',
        ];

        $this->messageHistory[] = $messageData;

        if ($recipient) {
            // Private message
            $targetUser = $this->findUserByName($recipient);
            if ($targetUser) {
                $targetUser->receiveMessage($message, $sender);
                echo "Private message from {$sender->getName()} to {$recipient}: {$message}\n";
            } else {
                echo "User {$recipient} not found\n";
            }
        } else {
            // Broadcast message
            $this->broadcastMessage($message, $sender);
        }
    }

    public function addUser(User $user): void
    {
        $this->users[$user->getId()] = $user;
        echo "User {$user->getName()} joined the chat\n";

        // Notify everyone about the new user
        $this->broadcastSystemMessage("User {$user->getName()} has joined the chat", $user);
    }

    public function removeUser(User $user): void
    {
        unset($this->users[$user->getId()]);
        echo "User {$user->getName()} left the chat\n";

        // Notify everyone that a user left the chat
        $this->broadcastSystemMessage("User {$user->getName()} has left the chat");
    }

    public function broadcastMessage(string $message, User $sender): void
    {
        foreach ($this->users as $user) {
            if ($user->getId() !== $sender->getId()) {
                $user->receiveMessage($message, $sender);
            }
        }
        echo "Broadcast message from {$sender->getName()}: {$message}\n";
    }

    /**
     * @return array<string, User>
     */
    public function getUsers(): array
    {
        return $this->users;
    }

    /**
     * @phpstan-return array<MessageData>
     */
    public function getMessageHistory(): array
    {
        return $this->messageHistory;
    }

    /**
     * @phpstan-return array<MessageData>
     */
    public function getMessagesForUser(string $userId, int $limit = 10): array
    {
        $userMessages = array_filter($this->messageHistory, function ($msg) use ($userId) {
            return $msg['recipient'] === $userId || $msg['type'] === 'broadcast';
        });

        return \array_slice($userMessages, -$limit);
    }

    private function findUserByName(string $name): ?User
    {
        foreach ($this->users as $user) {
            if ($user->getName() === $name) {
                return $user;
            }
        }

        return null;
    }

    private function broadcastSystemMessage(string $message, ?User $excludeUser = null): void
    {
        foreach ($this->users as $user) {
            if (!$excludeUser || $user->getId() !== $excludeUser->getId()) {
                $user->receiveMessage("[SYSTEM] {$message}", new SystemUser());
            }
        }
    }
}

// Base user class
abstract class User implements UserInterface
{
    protected string $id;

    protected string $name;

    protected ChatMediatorInterface $mediator;

    public function __construct(string $name, ChatMediatorInterface $mediator)
    {
        $this->id = uniqid('user_', true);
        $this->name = $name;
        $this->mediator = $mediator;
    }

    public function sendMessage(string $message, ?string $recipient = null): void
    {
        $this->mediator->sendMessage($message, $this, $recipient);
    }

    public function receiveMessage(string $message, self $sender): void
    {
        echo "{$this->name} received: {$message} (from {$sender->getName()})\n";
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getId(): string
    {
        return $this->id;
    }
}

// Regular user
class RegularUser extends User
{
    public function receiveMessage(string $message, User $sender): void
    {
        if ($sender instanceof SystemUser) {
            echo "[{$this->name}] System notification: {$message}\n";
        } else {
            echo "[{$this->name}] Message from {$sender->getName()}: {$message}\n";
        }
    }
}

// Moderator
class Moderator extends User
{
    public function receiveMessage(string $message, User $sender): void
    {
        if ($sender instanceof SystemUser) {
            echo "[MODERATOR {$this->name}] System: {$message}\n";
        } else {
            echo "[MODERATOR {$this->name}] From {$sender->getName()}: {$message}\n";
        }
    }

    public function kickUser(string $userName): void
    {
        $user = $this->findUserByName($userName);
        if ($user) {
            $this->mediator->removeUser($user);
            echo "User {$userName} has been kicked by moderator {$this->name}\n";
        }
    }

    public function banUser(string $userName): void
    {
        $user = $this->findUserByName($userName);
        if ($user) {
            $this->mediator->removeUser($user);
            echo "User {$userName} has been banned by moderator {$this->name}\n";
        }
    }

    private function findUserByName(string $name): ?User
    {
        foreach ($this->mediator->getUsers() as $user) {
            if ($user->getName() === $name) {
                return $user;
            }
        }

        return null;
    }
}

// Administrator
class Administrator extends User
{
    public function receiveMessage(string $message, User $sender): void
    {
        if ($sender instanceof SystemUser) {
            echo "[ADMIN {$this->name}] System: {$message}\n";
        } else {
            echo "[ADMIN {$this->name}] From {$sender->getName()}: {$message}\n";
        }
    }

    public function promoteToModerator(string $userName): void
    {
        echo "User {$userName} has been promoted to moderator by admin {$this->name}\n";
    }

    /**
     * @return array{total_users: int, total_messages: int, online_users: array<string>}
     */
    public function getSystemStats(): array
    {
        return [
            'total_users' => \count($this->mediator->getUsers()),
            'total_messages' => \count($this->mediator->getMessageHistory()),
            'online_users' => array_map(fn ($user) => $user->getName(), $this->mediator->getUsers()),
        ];
    }
}

// System user for system messages
class SystemUser extends User
{
    public function __construct()
    {
        parent::__construct('System', new ChatMediator());
        $this->id = 'system';
    }

    public function sendMessage(string $message, ?string $recipient = null): void
    {
        // System messages are not sent through the mediator
    }

    public function receiveMessage(string $message, User $sender): void
    {
        // The system does not receive messages
    }
}

// User factory
class UserFactory
{
    public static function createUser(string $type, string $name, ChatMediatorInterface $mediator): User
    {
        return match ($type) {
            'regular' => new RegularUser($name, $mediator),
            'moderator' => new Moderator($name, $mediator),
            'admin' => new Administrator($name, $mediator),
            default => throw new \InvalidArgumentException("Unknown user type: {$type}")
        };
    }
}

// Demo class
