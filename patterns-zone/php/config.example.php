<?php

/**
 * Example configuration file for PHP Design Patterns Demo
 * Copy this file to config.php and adjust to your needs
 */

return [
    // Application settings
    'app' => [
        'name' => 'PHP Design Patterns Demo',
        'env' => 'development',
        'debug' => true,
        'url' => 'http://localhost:8000',
        'timezone' => 'Europe/Moscow',
    ],

    // Database settings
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

    // Email settings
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

    // Cache settings
    'cache' => [
        'driver' => 'file',
        'prefix' => 'patterns_demo',
        'ttl' => 3600, // 1 hour
    ],

    // Logging settings
    'logging' => [
        'level' => 'debug',
        'channel' => 'stack',
        'path' => __DIR__ . '/../storage/logs/app.log',
    ],

    // Session settings
    'session' => [
        'driver' => 'file',
        'lifetime' => 120, // 2 hours
        'path' => __DIR__ . '/../storage/sessions',
    ],

    // Payment system settings
    'payments' => [
        'stripe' => [
            'public_key' => '',
            'secret_key' => '',
            'webhook_secret' => '',
        ],
        'paypal' => [
            'client_id' => '',
            'client_secret' => '',
            'mode' => 'sandbox', // sandbox or live
        ],
        'bank_transfer' => [
            'enabled' => true,
            'processing_days' => 3,
        ],
    ],

    // External services settings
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

    // Security settings
    'security' => [
        'encryption_key' => '', // Generate a random key
        'csrf_protection' => true,
        'rate_limiting' => [
            'enabled' => true,
            'max_attempts' => 60,
            'decay_minutes' => 1,
        ],
    ],

    // Demo settings
    'demo' => [
        'enabled' => true,
        'sample_data' => true,
        'auto_cleanup' => true,
        'cleanup_interval' => 3600, // 1 hour
    ],
];



