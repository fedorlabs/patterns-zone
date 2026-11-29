<?php

namespace PatternsZone\Behavioral\Mediator;

/**
 * Mediator Pattern - Chat Mediator
 *
 * Определяет объект, который инкапсулирует способ взаимодействия набора объектов.
 * Позволяет уменьшить связанность между объектами, избегая прямых ссылок друг на друга.
 */

// Интерфейс медиатора
interface ChatMediatorInterface
{
    public function sendMessage(string $message, User $sender, ?string $recipient = null): void;
    public function addUser(User $user): void;
    public function removeUser(User $user): void;
    public function broadcastMessage(string $message, User $sender): void;
}

// Интерфейс пользователя
interface UserInterface
{
    public function sendMessage(string $message, ?string $recipient = null): void;
    public function receiveMessage(string $message, User $sender): void;
    public function getName(): string;
    public function getId(): string;
}

// Конкретный медиатор - чат-система
class ChatMediator implements ChatMediatorInterface
{
    private array $users = [];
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
            // Приватное сообщение
            $targetUser = $this->findUserByName($recipient);
            if ($targetUser) {
                $targetUser->receiveMessage($message, $sender);
                echo "Private message from {$sender->getName()} to {$recipient}: {$message}\n";
            } else {
                echo "User {$recipient} not found\n";
            }
        } else {
            // Широковещательное сообщение
            $this->broadcastMessage($message, $sender);
        }
    }

    public function addUser(User $user): void
    {
        $this->users[$user->getId()] = $user;
        echo "User {$user->getName()} joined the chat\n";

        // Уведомляем всех о новом пользователе
        $this->broadcastSystemMessage("User {$user->getName()} has joined the chat", $user);
    }

    public function removeUser(User $user): void
    {
        unset($this->users[$user->getId()]);
        echo "User {$user->getName()} left the chat\n";

        // Уведомляем всех о том, что пользователь покинул чат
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

    public function getUsers(): array
    {
        return $this->users;
    }

    public function getMessageHistory(): array
    {
        return $this->messageHistory;
    }

    public function getMessagesForUser(string $userId, int $limit = 10): array
    {
        $userMessages = array_filter($this->messageHistory, function ($msg) use ($userId) {
            return $msg['recipient'] === $userId || $msg['type'] === 'broadcast';
        });

        return array_slice($userMessages, -$limit);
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
            if (! $excludeUser || $user->getId() !== $excludeUser->getId()) {
                $user->receiveMessage("[SYSTEM] {$message}", new SystemUser());
            }
        }
    }
}

// Базовый класс пользователя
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

    public function receiveMessage(string $message, User $sender): void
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

// Обычный пользователь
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

// Модератор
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

// Администратор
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

    public function getSystemStats(): array
    {
        return [
            'total_users' => count($this->mediator->getUsers()),
            'total_messages' => count($this->mediator->getMessageHistory()),
            'online_users' => array_map(fn ($user) => $user->getName(), $this->mediator->getUsers()),
        ];
    }
}

// Системный пользователь для системных сообщений
class SystemUser extends User
{
    public function __construct()
    {
        parent::__construct('System', new ChatMediator());
        $this->id = 'system';
    }

    public function sendMessage(string $message, ?string $recipient = null): void
    {
        // Системные сообщения не отправляются через медиатор
    }

    public function receiveMessage(string $message, User $sender): void
    {
        // Система не получает сообщения
    }
}

// Фабрика пользователей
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

// Демонстрационный класс
class ChatDemo
{
    public function demonstrateChat(): void
    {
        echo "=== ДЕМОНСТРАЦИЯ МЕДИАТОРА (ЧАТ-СИСТЕМА) ===\n\n";

        // Создаем медиатор
        $mediator = new ChatMediator();

        // Создаем пользователей
        $alice = UserFactory::createUser('regular', 'Alice', $mediator);
        $bob = UserFactory::createUser('regular', 'Bob', $mediator);
        $charlie = UserFactory::createUser('moderator', 'Charlie', $mediator);
        $diana = UserFactory::createUser('admin', 'Diana', $mediator);

        // Добавляем пользователей в чат
        $mediator->addUser($alice);
        $mediator->addUser($bob);
        $mediator->addUser($charlie);
        $mediator->addUser($diana);

        echo "\n--- Chat Activity ---\n";

        // Отправляем сообщения
        $alice->sendMessage("Hello everyone!");
        $bob->sendMessage("Hi Alice!", "Alice");
        $charlie->sendMessage("Welcome to our chat!");
        $diana->sendMessage("Please follow the chat rules");

        echo "\n--- Moderator Actions ---\n";
        if ($charlie instanceof Moderator) {
            $charlie->kickUser("Bob");
        }

        echo "\n--- Admin Actions ---\n";
        if ($diana instanceof Administrator) {
            $stats = $diana->getSystemStats();
            echo "System stats: " . json_encode($stats) . "\n";
        }

        echo "\n--- User Leaves ---\n";
        $mediator->removeUser($alice);

        echo "\n--- Final Messages ---\n";
        $bob->sendMessage("Goodbye everyone!");
    }
}
