# 🎯 Patterns Zone - Multi-Language Design Patterns Demo

Комплексное демонстрационное приложение, показывающее паттерны проектирования на различных языках программирования.

## 🌟 Особенности

- 🐘 **PHP** - Полная реализация всех 23 паттернов (готово)
- 🐍 **Python** - Планируется (Flask/Django)
- ☕ **Java** - Планируется (Spring Boot)
- 🟢 **Node.js** - Планируется (Express.js)
- 🔵 **Go** - Планируется (Gin/Echo)
- 🔷 **C#** - Планируется (.NET Core)

## 🚀 Быстрый старт

### С Docker (Рекомендуется)

```bash
# Клонируем репозиторий
git clone https://github.com/your-username/patterns-zone.git
cd patterns-zone

# Запускаем PHP версию
make up-php

# Или полная настройка
make dev-setup
```

### Без Docker

```bash
# PHP
cd php
composer install
composer demo
composer web
```

## 📋 Доступные команды

```bash
# Основные команды
make help          # Показать справку
make build         # Собрать Docker образы
make up            # Запустить все сервисы
make up-php        # Запустить только PHP
make down          # Остановить сервисы
make restart       # Перезапустить

# Разработка
make dev-setup     # Полная настройка
make test          # Запустить тесты
make demo          # Запустить демо
make web           # Открыть веб-интерфейс
make shell-php     # Войти в контейнер PHP

# Качество кода
make cs-fix        # Исправить стиль кода
make cs-check      # Проверить стиль кода

# Будущие языки
make up-python     # Python (планируется)
make up-java       # Java (планируется)
make up-node       # Node.js (планируется)
make up-go         # Go (планируется)
make up-csharp     # C# (планируется)
```

## 🏗️ Архитектура проекта

```
patterns-zone/
├── php/                    # PHP реализация (готово)
│   ├── src/               # Исходный код паттернов
│   ├── examples/          # Примеры использования
│   ├── public/            # Веб-интерфейс
│   ├── tests/             # Тесты
│   └── Dockerfile         # PHP Docker образ
├── python/                # Python реализация (планируется)
├── java/                  # Java реализация (планируется)
├── nodejs/                # Node.js реализация (планируется)
├── go/                    # Go реализация (планируется)
├── csharp/                # C# реализация (планируется)
├── nginx/                 # Nginx конфигурация
├── database/              # SQL скрипты
├── docker-compose.yml     # Docker Compose
└── Makefile              # Команды управления
```

## 🎯 Паттерны проектирования

### Creational Patterns (Порождающие)
- **Singleton** - Одиночка
- **Factory** - Фабрика
- **Builder** - Строитель
- **Prototype** - Прототип
- **Abstract Factory** - Абстрактная фабрика

### Structural Patterns (Структурные)
- **Adapter** - Адаптер
- **Bridge** - Мост
- **Composite** - Компоновщик
- **Decorator** - Декоратор
- **Facade** - Фасад
- **Flyweight** - Приспособленец
- **Proxy** - Заместитель

### Behavioral Patterns (Поведенческие)
- **Observer** - Наблюдатель
- **Strategy** - Стратегия
- **Command** - Команда
- **State** - Состояние
- **Template Method** - Шаблонный метод
- **Chain of Responsibility** - Цепочка обязанностей
- **Iterator** - Итератор
- **Mediator** - Посредник
- **Memento** - Снимок
- **Visitor** - Посетитель

## 🌐 Веб-интерфейс

После запуска `make up-php`:

- **Главная страница**: http://localhost:8000
- **API**: http://localhost:8000/api/
- **Демо**: http://localhost:8000/demo/

## 🧪 Тестирование

```bash
# Запуск тестов
make test

# Проверка стиля кода
make cs-check

# Исправление стиля кода
make cs-fix
```

## 📊 Мониторинг

```bash
# Просмотр логов
make logs

# Статус сервисов
make status

# Вход в контейнер
make shell-php
```

## 🔮 Планы развития

### Фаза 1: PHP (✅ Готово)
- [x] Все 23 паттерна реализованы
- [x] Веб-интерфейс
- [x] Docker поддержка
- [x] Тесты и документация

### Фаза 2: Python (🔄 В разработке)
- [ ] Flask/Django версия
- [ ] Те же паттерны на Python
- [ ] API совместимость

### Фаза 3: Java (📋 Планируется)
- [ ] Spring Boot версия
- [ ] Enterprise паттерны
- [ ] Микросервисная архитектура

### Фаза 4: Node.js (📋 Планируется)
- [ ] Express.js версия
- [ ] Async/await паттерны
- [ ] WebSocket поддержка

### Фаза 5: Go (📋 Планируется)
- [ ] Gin/Echo версия
- [ ] Concurrent паттерны
- [ ] High-performance демо

### Фаза 6: C# (📋 Планируется)
- [ ] .NET Core версия
- [ ] Enterprise паттерны
- [ ] Azure интеграция

## 🤝 Вклад в проект

1. Fork репозитория
2. Создайте feature branch
3. Внесите изменения
4. Добавьте тесты
5. Создайте Pull Request

## 📄 Лицензия

MIT License - см. [LICENSE](LICENSE)

## 🙏 Благодарности

- **Gang of Four** - за классификацию паттернов
- **PHP Community** - за вдохновение
- **Contributors** - за вклад в развитие

---

⭐ **Если проект был полезен, поставьте звезду!** ⭐
