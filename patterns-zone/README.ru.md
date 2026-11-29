# 🎯 Patterns Zone — Паттерны проектирования на PHP

> [English README](README.md)

Комплексное исполняемое демо **всех 23 паттернов Gang of Four** на современном PHP, показанных в контексте интернет-магазина.

Каждый паттерн — это рабочий код, который можно запустить, изучить и протестировать, а не просто слайды.

## 🌟 Особенности

- 🐘 **Все 23 паттерна GoF** на PHP 8.2+ (проверено на PHP 8.5)
- ▶️ **Запускаемые демо** — одна команда `composer demo` проходит по всем паттернам
- 🧪 **Тесты** на PHPUnit 10
- 🧹 **Инструменты качества кода** — php-cs-fixer (строгие правила) и PHPStan level max
- 🌐 **Интерактивное веб-демо** — запуск всех 23 демо паттернов в браузере через `composer web`, Docker для самого демо не нужен
- 🔍 **Бонус — Interpreter** — небольшой поисковый язык для каталога товаров

## 🚀 Быстрый старт

Нужны PHP 8.2+ и Composer. Для основного демо Docker не требуется:

```bash
git clone https://github.com/fedorlabs/patterns-zone.git
cd patterns-zone/php

composer install
composer demo      # демо всех 23 паттернов в терминале
composer test      # прогон тестов
composer analyse   # cs-check + phpstan + тесты
composer web       # интерактивное веб-демо на http://localhost:8000
```

### Веб-демо

`composer web` поднимает встроенный сервер PHP с интерактивной страницей на `http://localhost:8000`. На каждой из 23 карточек есть кнопка **Run demo**, которая запускает реальный код демо и показывает живой вывод прямо в карточке, плюс кнопка **Clear** для очистки вывода. Docker нужен только для полного веб-стека (nginx + MySQL + Redis) — сама страница демо работает без него.

### Make-цели (опционально, для удобства)

В корне репозитория есть `make`-шорткаты поверх тех же Composer-команд: `make local-web` (интерактивное веб-демо), `make local-demo`, `make local-test`, `make local-analyse`, `make local-install`. Docker-цели (`make up`, `make down`, …) управляют полным стеком nginx + MySQL + Redis. Полный список — `make help`.

### Docker (опционально)

Docker нужен только для полного веб-стека (nginx + MySQL + Redis):

```bash
make up-php        # запустить PHP + БД + redis
make down          # остановить сервисы
```

## 📋 Команды Composer

```bash
composer demo      # терминальное демо всех паттернов
composer test      # PHPUnit
composer cs-fix    # исправить стиль кода (php-cs-fixer)
composer cs-check  # проверить стиль кода
composer phpstan   # статический анализ (level max)
composer analyse   # cs-check + phpstan + тесты
composer web       # веб-демо на http://localhost:8000
```

## 🏗️ Структура проекта

```
patterns-zone/
└── php/                    # PHP реализация
    ├── src/                # код паттернов
    │   ├── Creational/     # Singleton, Factory, Builder, Prototype, AbstractFactory
    │   ├── Structural/     # Adapter, Bridge, Composite, Decorator, Facade, Flyweight, Proxy
    │   └── Behavioral/     # Observer, Strategy, Command, State, TemplateMethod,
    │                       # ChainOfResponsibility, Iterator, Mediator, Memento,
    │                       # Visitor, Interpreter
    ├── examples/           # DemoRunner — проходит по всем паттернам
    ├── public/             # веб-демо
    ├── tests/              # тесты PHPUnit
    ├── phpstan.neon        # конфиг PHPStan (level max + baseline)
    └── .php-cs-fixer.php   # строгие правила стиля
```

## 🎯 23 паттерна

### Порождающие (5)
Singleton, Factory, Builder, Prototype, Abstract Factory

### Структурные (7)
Adapter, Bridge, Composite, Decorator, Facade, Flyweight, Proxy

### Поведенческие (11)
Observer, Strategy, Command, State, Template Method, Chain of Responsibility, Iterator, Mediator, Memento, Visitor, Interpreter

Все демо работают в контексте интернет-магазина: товары, заказы, ценообразование, уведомления — каждый паттерн решает реалистичную задачу, а не абстрактный пример.

## 🧪 Гейты качества

- **php-cs-fixer** — строгий набор правил (PSR-12, `declare(strict_types=1)`, ordered imports, trailing commas)
- **PHPStan level max** с небольшим baseline под легаси-долг типизации; новые ошибки гейт не пропускает
- **PHPUnit 10** со строгими метаданными покрытия

Всё сразу: `composer analyse`.

## 🤝 Вклад в проект

1. Fork репозитория
2. Создайте feature branch
3. Внесите изменения (перед коммитом `composer cs-fix`)
4. Добавьте тесты
5. Создайте Pull Request

## 📄 Лицензия

MIT License — см. [LICENSE](php/LICENSE)

---

⭐ **Если проект был полезен, поставьте звезду!** ⭐
