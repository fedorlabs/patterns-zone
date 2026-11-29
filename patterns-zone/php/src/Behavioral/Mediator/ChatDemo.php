<?php

declare(strict_types=1);

namespace PatternsZone\Behavioral\Mediator;

class ChatDemo
{
    public function demonstrateChat(): void
    {
        echo "=== MEDIATOR DEMO (CHAT SYSTEM) ===\n\n";

        // Create the mediator
        $mediator = new ChatMediator();

        // Create users
        $alice = UserFactory::createUser('regular', 'Alice', $mediator);
        $bob = UserFactory::createUser('regular', 'Bob', $mediator);
        $charlie = UserFactory::createUser('moderator', 'Charlie', $mediator);
        $diana = UserFactory::createUser('admin', 'Diana', $mediator);

        // Add users to the chat
        $mediator->addUser($alice);
        $mediator->addUser($bob);
        $mediator->addUser($charlie);
        $mediator->addUser($diana);

        echo "\n--- Chat Activity ---\n";

        // Send messages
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
