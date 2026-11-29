<?php

declare(strict_types=1);

namespace PatternsZone\Behavioral\Mediator;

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
        $alice->sendMessage('Hello everyone!');
        $bob->sendMessage('Hi Alice!', 'Alice');
        $charlie->sendMessage('Welcome to our chat!');
        $diana->sendMessage('Please follow the chat rules');

        echo "\n--- Moderator Actions ---\n";
        if ($charlie instanceof Moderator) {
            $charlie->kickUser('Bob');
        }

        echo "\n--- Admin Actions ---\n";
        if ($diana instanceof Administrator) {
            $stats = $diana->getSystemStats();
            echo 'System stats: ' . json_encode($stats) . "\n";
        }

        echo "\n--- User Leaves ---\n";
        $mediator->removeUser($alice);

        echo "\n--- Final Messages ---\n";
        $bob->sendMessage('Goodbye everyone!');
    }
}
