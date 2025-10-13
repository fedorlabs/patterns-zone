<?php

/**
 * Пример конфигурационного файла для PHP Design Patterns Demo
 * Скопируйте этот файл в config.php и настройте под свои нужды
 */

return [
    // Настройки приложения
    'app' => [
        'name' => 'PHP Design Patterns Demo',
        'env' => 'development',
        'debug' => true,
        'url' => 'http://localhost:8000',
        'timezone' => 'Europe/Moscow',
    ],

    // Настройки базы данных
    'database' => [
        'host' => 'localhost',
        'name' => 'ecommerce_demo',
        'user' => 'root',
        'pass' => '',
        'charset' => 'utf8mb4',
        'options' => [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ],
    ],

    // Настройки email
    'mail' => [
        'driver' => 'smtp',
        'host' => 'smtp.gmail.com',
        'port' => 587,
        'username' => '',
        'password' => '',
        'encryption' => 'tls',
        'from' => [
            'address' => 'noreply@patterns-zone.com',
            'name' => 'Patterns Zone',
        ],
    ],

    // Настройки кэширования
    'cache' => [
        'driver' => 'file',
        'prefix' => 'patterns_demo',
        'ttl' => 3600, // 1 час
    ],

    // Настройки логирования
    'logging' => [
        'level' => 'debug',
        'channel' => 'stack',
        'path' => __DIR__ . '/../storage/logs/app.log',
    ],

    // Настройки сессий
    'session' => [
        'driver' => 'file',
        'lifetime' => 120, // 2 часа
        'path' => __DIR__ . '/../storage/sessions',
    ],

    // Настройки платежных систем
    'payments' => [
        'stripe' => [
            'public_key' => '',
            'secret_key' => '',
            'webhook_secret' => '',
        ],
        'paypal' => [
            'client_id' => '',
            'client_secret' => '',
            'mode' => 'sandbox', // sandbox или live
        ],
        'bank_transfer' => [
            'enabled' => true,
            'processing_days' => 3,
        ],
    ],

    // Настройки внешних сервисов
    'services' => [
        'sendgrid' => [
            'api_key' => '',
            'from_email' => 'noreply@patterns-zone.com',
        ],
        'mailgun' => [
            'domain' => '',
            'secret' => '',
            'from_email' => 'noreply@patterns-zone.com',
        ],
    ],

    // Настройки безопасности
    'security' => [
        'encryption_key' => '', // Сгенерируйте случайный ключ
        'csrf_protection' => true,
        'rate_limiting' => [
            'enabled' => true,
            'max_attempts' => 60,
            'decay_minutes' => 1,
        ],
    ],

    // Настройки демонстрации
    'demo' => [
        'enabled' => true,
        'sample_data' => true,
        'auto_cleanup' => true,
        'cleanup_interval' => 3600, // 1 час
    ],
];



