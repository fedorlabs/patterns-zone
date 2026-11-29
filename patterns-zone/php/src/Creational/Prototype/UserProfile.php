<?php

declare(strict_types=1);

namespace PatternsZone\Creational\Prototype;

/**
 * Prototype Pattern - User Profile.
 *
 * Позволяет клонировать сложные объекты профилей пользователей
 * для создания новых профилей с похожими настройками.
 */
class UserProfile
{
    private string $id;

    private string $username;

    private string $email;

    private array $preferences;

    private array $permissions;

    private array $subscriptions;

    private \DateTime $createdAt;

    public function __construct(string $username, string $email)
    {
        $this->id = uniqid('user_', true);
        $this->username = $username;
        $this->email = $email;
        $this->preferences = [];
        $this->permissions = [];
        $this->subscriptions = [];
        $this->createdAt = new \DateTime();
    }

    public function clone(): self
    {
        $cloned = clone $this;
        $cloned->id = uniqid('user_', true);
        $cloned->createdAt = new \DateTime();

        return $cloned;
    }

    public function setPreferences(array $preferences): void
    {
        $this->preferences = $preferences;
    }

    public function setPermissions(array $permissions): void
    {
        $this->permissions = $permissions;
    }

    public function setSubscriptions(array $subscriptions): void
    {
        $this->subscriptions = $subscriptions;
    }

    public function getId(): string
    {
        return $this->id;
    }

    public function getUsername(): string
    {
        return $this->username;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function getPreferences(): array
    {
        return $this->preferences;
    }

    public function getPermissions(): array
    {
        return $this->permissions;
    }

    public function getSubscriptions(): array
    {
        return $this->subscriptions;
    }

    public function getCreatedAt(): \DateTime
    {
        return $this->createdAt;
    }

    public function updateUsername(string $username): void
    {
        $this->username = $username;
    }

    public function updateEmail(string $email): void
    {
        $this->email = $email;
    }
}

/**
 * Cloneable interface for PHP 8+.
 */
interface Cloneable
{
    public function clone(): self;
}
