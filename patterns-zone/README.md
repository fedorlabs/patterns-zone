# 🎯 Patterns Zone — Design Patterns in PHP

[![CI](https://github.com/fedorlabs/patterns-zone/actions/workflows/ci.yml/badge.svg)](https://github.com/fedorlabs/patterns-zone/actions/workflows/ci.yml)
[![PHP 8.2+](https://img.shields.io/badge/PHP-8.2%2B-777BB4?logo=php&logoColor=white)](https://www.php.net/)
[![23 GoF patterns](https://img.shields.io/badge/GoF%20patterns-23%2F23-brightgreen)](php/src)
[![Tests](https://img.shields.io/badge/tests-20%20passed-brightgreen)](php/tests)
[![License: MIT](https://img.shields.io/badge/License-MIT-yellow.svg)](php/LICENSE)

> [README на русском](README.ru.md)

A comprehensive, runnable demonstration of **all 23 Gang of Four design patterns** in modern PHP, shown in the context of an e-commerce application.

Every pattern is executable code you can run, inspect and test — not just slides.

## 🌟 Features

- 🐘 **All 23 GoF patterns** implemented in PHP 8.2+ (tested on PHP 8.5)
- ▶️ **Runnable demos** — a single `composer demo` walks through every pattern
- 🧪 **Tests** with PHPUnit 10
- 🧹 **Code quality tooling** — php-cs-fixer (strict rules) and PHPStan level max
- 🌐 **Interactive web demo** — run all 23 pattern demos in your browser via `composer web`, no Docker needed for the demo itself
- 🔍 **Interpreter bonus** — a small search-query language for the product catalog

## 🚀 Quick start

Requires PHP 8.2+ and Composer. No Docker needed for the core demo:

```bash
git clone https://github.com/fedorlabs/patterns-zone.git
cd patterns-zone/php

composer install
composer demo      # run all 23 pattern demos in the terminal
composer test      # run the test suite
composer analyse   # cs-check + phpstan + tests
composer web       # interactive web demo at http://localhost:8000
```

### Web demo

`composer web` starts PHP's built-in server and opens an interactive demo page at `http://localhost:8000`. Each of the 23 pattern cards has a **Run demo** button that executes the real demo code and shows the live console output right inside the card, plus a **Clear** button to reset the output. Docker is only needed for the full web stack (nginx + MySQL + Redis) — the demo page itself works without it.

![Web interface](screenshots/web-interface.png)

### Make targets (optional convenience)

The repo root has `make` shortcuts that wrap the same Composer commands: `make local-web` (interactive web demo), `make local-demo`, `make local-test`, `make local-analyse`, `make local-install`. Docker targets (`make up`, `make down`, …) manage the full nginx + MySQL + Redis stack. Run `make help` for the full list.

### Docker (optional)

Docker is only needed for the full web stack (nginx + MySQL + Redis):

```bash
make up-php        # start PHP + database + redis
make down          # stop services
```

## 📋 Composer commands

```bash
composer demo      # terminal demo of all patterns
composer test      # PHPUnit
composer cs-fix    # fix code style (php-cs-fixer)
composer cs-check  # check code style
composer phpstan   # static analysis (level max)
composer analyse   # cs-check + phpstan + tests
composer web       # web demo on http://localhost:8000
```

## 🏗️ Project layout

```
patterns-zone/
└── php/                    # PHP implementation
    ├── src/                # pattern source code
    │   ├── Creational/     # Singleton, Factory, Builder, Prototype, AbstractFactory
    │   ├── Structural/     # Adapter, Bridge, Composite, Decorator, Facade, Flyweight, Proxy
    │   └── Behavioral/     # Observer, Strategy, Command, State, TemplateMethod,
    │                       # ChainOfResponsibility, Iterator, Mediator, Memento,
    │                       # Visitor, Interpreter
    ├── examples/           # DemoRunner — walks through all patterns
    ├── public/             # web demo
    ├── tests/              # PHPUnit tests
    ├── phpstan.neon        # PHPStan config (level max + baseline)
    └── .php-cs-fixer.php   # strict code-style rules
```

## 🎯 The 23 patterns

### Creational (5)
Singleton, Factory, Builder, Prototype, Abstract Factory

### Structural (7)
Adapter, Bridge, Composite, Decorator, Facade, Flyweight, Proxy

### Behavioral (11)
Observer, Strategy, Command, State, Template Method, Chain of Responsibility, Iterator, Mediator, Memento, Visitor, Interpreter

All demos run in the context of an online store: products, orders, pricing, notifications — so each pattern is shown solving a realistic problem rather than an abstract example.

## 🧪 Quality gates

- **php-cs-fixer** — strict ruleset (PSR-12, `declare(strict_types=1)`, ordered imports, trailing commas)
- **PHPStan level max** with a small baseline for legacy typing debt; new errors fail the gate
- **PHPUnit 10** with strict coverage metadata

Run everything at once: `composer analyse`.

## 🤝 Contributing

1. Fork the repository
2. Create a feature branch
3. Make your changes (`composer cs-fix` before committing)
4. Add tests
5. Open a Pull Request

## 📄 License

MIT License — see [LICENSE](php/LICENSE)

---

⭐ If you find this useful, give the project a star! ⭐
