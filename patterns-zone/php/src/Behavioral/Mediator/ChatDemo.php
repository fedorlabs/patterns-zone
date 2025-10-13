<?php

namespace PatternsZone\Behavioral\Mediator;

use PatternsZone\Behavioral\Mediator\ChatMediator\ChatDemo as BaseChatDemo;

/**
 * Демонстрационный класс для Mediator Pattern
 */
class ChatDemo
{
    public function demonstrateChat(): void
    {
        $demo = new BaseChatDemo();
        $demo->demonstrateChat();
    }
}
