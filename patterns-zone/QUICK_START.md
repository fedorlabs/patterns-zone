# 🚀 Быстрый старт - Patterns Zone

## ⚡ Проблема с портами решена!

У вас заняты порты 3306 (MySQL), 80 (HTTP) и 443 (HTTPS). Мы настроили альтернативные порты.

## 🎯 Запуск проекта

### 1. Проверка портов
```bash
make check-ports
```

### 2. Запуск PHP версии
```bash
# Полная настройка
make dev-setup

# Или пошагово
make build
make up-php
make install
```

### 3. Доступ к сервисам
- **PHP Web**: http://localhost:8000
- **Database**: localhost:3307 (альтернативный порт)
- **Redis**: localhost:6379
- **Nginx**: http://localhost:8080 (альтернативный порт)

## 🔧 Полезные команды

```bash
# Основные
make help          # Справка
make up-php        # Запуск PHP
make down          # Остановка
make logs          # Логи
make status        # Статус

# Разработка
make demo          # Демонстрация
make test          # Тесты
make web           # Открыть браузер
make shell-php     # Войти в контейнер

# Качество кода
make cs-check      # Проверка стиля
make cs-fix        # Исправление стиля
```

## 🐳 Docker команды

```bash
# Прямые Docker команды
docker-compose -f docker-compose.yml -f docker-compose.local.yml up -d
docker-compose -f docker-compose.yml -f docker-compose.local.yml down
docker-compose -f docker-compose.yml -f docker-compose.local.yml logs -f
```

## 🎯 Что дальше?

1. **Изучите паттерны** - откройте http://localhost:8000
2. **Запустите демо** - `make demo`
3. **Изучите код** - все в папке `php/src/`
4. **Добавьте другие языки** - Python, Java, Node.js, Go, C#

## 🆘 Решение проблем

### Порт занят?
```bash
# Проверьте какие порты заняты
make check-ports

# Используйте альтернативные порты
export PHP_PORT=9000
export DB_PORT=3308
make up-php
```

### Проблемы с Docker?
```bash
# Очистите Docker
make clean

# Пересоберите образы
make build
```

### Нужна помощь?
- 📖 README.md - полная документация
- 🐛 Issues - сообщите о проблемах
- 💬 Discussions - обсуждения

---

**🎉 Готово! Теперь вы можете изучать паттерны проектирования!**
