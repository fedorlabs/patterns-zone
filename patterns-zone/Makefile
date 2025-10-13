# Makefile для Patterns Zone - Multi-Language Design Patterns Demo

.PHONY: help build up down restart logs clean test demo web

# Цвета для вывода
RED=\033[0;31m
GREEN=\033[0;32m
YELLOW=\033[1;33m
BLUE=\033[0;34m
NC=\033[0m # No Color

help: ## Показать справку
	@echo "$(BLUE)Patterns Zone - Multi-Language Design Patterns Demo$(NC)"
	@echo ""
	@echo "$(GREEN)Доступные команды:$(NC)"
	@awk 'BEGIN {FS = ":.*?## "} /^[a-zA-Z_-]+:.*?## / {printf "  $(YELLOW)%-15s$(NC) %s\n", $$1, $$2}' $(MAKEFILE_LIST)

check-ports: ## Проверить занятые порты
	@echo "$(BLUE)Проверка портов...$(NC)"
	@./scripts/check-ports.sh

build: ## Собрать все Docker образы
	@echo "$(BLUE)Сборка Docker образов...$(NC)"
	docker-compose build

up: ## Запустить все сервисы
	@echo "$(GREEN)Запуск сервисов...$(NC)"
	docker-compose -f docker-compose.yml -f docker-compose.local.yml up -d
	@echo "$(GREEN)Сервисы запущены!$(NC)"
	@echo "$(YELLOW)PHP: http://localhost:8000$(NC)"
	@echo "$(YELLOW)Database: localhost:3307$(NC)"
	@echo "$(YELLOW)Redis: localhost:6379$(NC)"
	@echo "$(YELLOW)Nginx: http://localhost:8080$(NC)"

up-php: ## Запустить только PHP сервис
	@echo "$(BLUE)Запуск PHP сервиса...$(NC)"
	docker-compose -f docker-compose.yml -f docker-compose.local.yml up -d php database redis

up-python: ## Запустить Python сервис (будущее)
	@echo "$(BLUE)Запуск Python сервиса...$(NC)"
	docker-compose --profile python up -d python database redis

up-java: ## Запустить Java сервис (будущее)
	@echo "$(BLUE)Запуск Java сервиса...$(NC)"
	docker-compose --profile java up -d java database redis

up-node: ## Запустить Node.js сервис (будущее)
	@echo "$(BLUE)Запуск Node.js сервиса...$(NC)"
	docker-compose --profile node up -d node database redis

up-go: ## Запустить Go сервис (будущее)
	@echo "$(BLUE)Запуск Go сервиса...$(NC)"
	docker-compose --profile go up -d go database redis

up-csharp: ## Запустить C# сервис (будущее)
	@echo "$(BLUE)Запуск C# сервиса...$(NC)"
	docker-compose --profile csharp up -d csharp database redis

down: ## Остановить все сервисы
	@echo "$(RED)Остановка сервисов...$(NC)"
	docker-compose -f docker-compose.yml -f docker-compose.local.yml down

restart: ## Перезапустить сервисы
	@echo "$(YELLOW)Перезапуск сервисов...$(NC)"
	docker-compose -f docker-compose.yml -f docker-compose.local.yml restart

logs: ## Показать логи всех сервисов
	docker-compose -f docker-compose.yml -f docker-compose.local.yml logs -f

logs-php: ## Показать логи PHP сервиса
	docker-compose -f docker-compose.yml -f docker-compose.local.yml logs -f php

logs-db: ## Показать логи базы данных
	docker-compose -f docker-compose.yml -f docker-compose.local.yml logs -f database

clean: ## Очистить Docker ресурсы
	@echo "$(RED)Очистка Docker ресурсов...$(NC)"
	docker-compose -f docker-compose.yml -f docker-compose.local.yml down -v
	docker system prune -f
	docker volume prune -f

test: ## Запустить тесты
	@echo "$(BLUE)Запуск тестов...$(NC)"
	docker-compose -f docker-compose.yml -f docker-compose.local.yml exec php composer test

demo: ## Запустить демонстрацию
	@echo "$(BLUE)Запуск демонстрации...$(NC)"
	docker-compose -f docker-compose.yml -f docker-compose.local.yml exec php composer demo

web: ## Открыть веб-интерфейс
	@echo "$(GREEN)Веб-интерфейс доступен по адресу: http://localhost:8000$(NC)"
	@echo "$(YELLOW)Нажмите Ctrl+C для выхода$(NC)"
	@open http://localhost:8000 || echo "Откройте http://localhost:8000 в браузере"

install: ## Установить зависимости
	@echo "$(BLUE)Установка зависимостей...$(NC)"
	docker-compose -f docker-compose.yml -f docker-compose.local.yml exec php composer install

cs-fix: ## Исправить код стиль
	@echo "$(BLUE)Исправление стиля кода...$(NC)"
	docker-compose -f docker-compose.yml -f docker-compose.local.yml exec php composer cs-fix

cs-check: ## Проверить стиль кода
	@echo "$(BLUE)Проверка стиля кода...$(NC)"
	docker-compose -f docker-compose.yml -f docker-compose.local.yml exec php composer cs-check

shell-php: ## Войти в контейнер PHP
	docker-compose -f docker-compose.yml -f docker-compose.local.yml exec php bash

shell-db: ## Войти в контейнер базы данных
	docker-compose -f docker-compose.yml -f docker-compose.local.yml exec database mysql -u patterns -ppatterns123 patterns_zone

status: ## Показать статус сервисов
	@echo "$(BLUE)Статус сервисов:$(NC)"
	docker-compose -f docker-compose.yml -f docker-compose.local.yml ps

# Команды для разработки
dev-setup: build up install ## Полная настройка для разработки
	@echo "$(GREEN)Настройка завершена!$(NC)"
	@echo "$(YELLOW)Доступные URL:$(NC)"
	@echo "  PHP: http://localhost:8000"
	@echo "  Database: localhost:3307"
	@echo "  Redis: localhost:6379"
	@echo "  Nginx: http://localhost:8080"

# Команды для будущих языков
setup-python: ## Настройка Python (будущее)
	@echo "$(YELLOW)Python поддержка будет добавлена в будущем$(NC)"

setup-java: ## Настройка Java (будущее)
	@echo "$(YELLOW)Java поддержка будет добавлена в будущем$(NC)"

setup-node: ## Настройка Node.js (будущее)
	@echo "$(YELLOW)Node.js поддержка будет добавлена в будущем$(NC)"

setup-go: ## Настройка Go (будущее)
	@echo "$(YELLOW)Go поддержка будет добавлена в будущем$(NC)"

setup-csharp: ## Настройка C# (будущее)
	@echo "$(YELLOW)C# поддержка будет добавлена в будущем$(NC)"
