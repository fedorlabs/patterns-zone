# Makefile for Patterns Zone - Design Patterns Demo

.PHONY: help build up down restart logs clean test demo web install analyse \
	local-install local-demo local-test local-analyse local-web local-cs-fix

# Output colors
RED=\033[0;31m
GREEN=\033[0;32m
YELLOW=\033[1;33m
BLUE=\033[0;34m
NC=\033[0m # No Color

help: ## Show help
	@echo "$(BLUE)Patterns Zone - Multi-Language Design Patterns Demo$(NC)"
	@echo ""
	@echo "$(GREEN)Available commands:$(NC)"
	@awk 'BEGIN {FS = ":.*?## "} /^[a-zA-Z_-]+:.*?## / {printf "  $(YELLOW)%-15s$(NC) %s\n", $$1, $$2}' $(MAKEFILE_LIST)

check-ports: ## Check occupied ports
	@echo "$(BLUE)Checking ports...$(NC)"
	@./scripts/check-ports.sh

build: ## Build all Docker images
	@echo "$(BLUE)Building Docker images...$(NC)"
	docker-compose build

up: ## Start all services
	@echo "$(GREEN)Starting services...$(NC)"
	docker-compose -f docker-compose.yml -f docker-compose.local.yml up -d
	@echo "$(GREEN)Services are running!$(NC)"
	@echo "$(YELLOW)PHP: http://localhost:8000$(NC)"
	@echo "$(YELLOW)Database: localhost:3307$(NC)"
	@echo "$(YELLOW)Redis: localhost:6379$(NC)"
	@echo "$(YELLOW)Nginx: http://localhost:8080$(NC)"

up-php: ## Start only the PHP service
	@echo "$(BLUE)Starting PHP service...$(NC)"
	docker-compose -f docker-compose.yml -f docker-compose.local.yml up -d php database redis

up-python: ## Start Python service (future)
	@echo "$(BLUE)Starting Python service...$(NC)"
	docker-compose --profile python up -d python database redis

up-java: ## Start Java service (future)
	@echo "$(BLUE)Starting Java service...$(NC)"
	docker-compose --profile java up -d java database redis

up-node: ## Start Node.js service (future)
	@echo "$(BLUE)Starting Node.js service...$(NC)"
	docker-compose --profile node up -d node database redis

up-go: ## Start Go service (future)
	@echo "$(BLUE)Starting Go service...$(NC)"
	docker-compose --profile go up -d go database redis

up-csharp: ## Start C# service (future)
	@echo "$(BLUE)Starting C# service...$(NC)"
	docker-compose --profile csharp up -d csharp database redis

down: ## Stop all services
	@echo "$(RED)Stopping services...$(NC)"
	docker-compose -f docker-compose.yml -f docker-compose.local.yml down

restart: ## Restart services
	@echo "$(YELLOW)Restarting services...$(NC)"
	docker-compose -f docker-compose.yml -f docker-compose.local.yml restart

logs: ## Show logs of all services
	docker-compose -f docker-compose.yml -f docker-compose.local.yml logs -f

logs-php: ## Show PHP service logs
	docker-compose -f docker-compose.yml -f docker-compose.local.yml logs -f php

logs-db: ## Show database logs
	docker-compose -f docker-compose.yml -f docker-compose.local.yml logs -f database

clean: ## Clean Docker resources
	@echo "$(RED)Cleaning Docker resources...$(NC)"
	docker-compose -f docker-compose.yml -f docker-compose.local.yml down -v
	docker system prune -f
	docker volume prune -f

test: ## Run tests
	@echo "$(BLUE)Running tests...$(NC)"
	docker-compose -f docker-compose.yml -f docker-compose.local.yml exec php composer test

demo: ## Run the demo
	@echo "$(BLUE)Running demo...$(NC)"
	docker-compose -f docker-compose.yml -f docker-compose.local.yml exec php composer demo

web: ## Open the web interface
	@echo "$(GREEN)Web interface available at: http://localhost:8000$(NC)"
	@echo "$(YELLOW)Press Ctrl+C to exit$(NC)"
	@open http://localhost:8000 || echo "Open http://localhost:8000 in your browser"

install: ## Install dependencies
	@echo "$(BLUE)Installing dependencies...$(NC)"
	docker-compose -f docker-compose.yml -f docker-compose.local.yml exec php composer install

analyse: ## Run full analysis (cs-check + phpstan + tests) in Docker
	@echo "$(BLUE)Running analysis...$(NC)"
	docker-compose -f docker-compose.yml -f docker-compose.local.yml exec php composer analyse

# Local development (no Docker required, PHP 8.3+ and Composer on the host)
local-install: ## Install PHP dependencies locally
	@echo "$(BLUE)Installing dependencies...$(NC)"
	cd php && composer install

local-demo: ## Run the demo of all 23 patterns locally
	@echo "$(BLUE)Running demo...$(NC)"
	cd php && composer demo

local-test: ## Run tests locally
	@echo "$(BLUE)Running tests...$(NC)"
	cd php && composer test

local-analyse: ## Run full analysis (cs-check + phpstan + tests) locally
	@echo "$(BLUE)Running analysis...$(NC)"
	cd php && composer analyse

local-web: ## Start the interactive web demo locally (http://localhost:8000)
	@echo "$(GREEN)Web demo available at: http://localhost:8000$(NC)"
	cd php && composer web

local-cs-fix: ## Fix code style locally
	@echo "$(BLUE)Fixing code style...$(NC)"
	cd php && composer cs-fix

cs-fix: ## Fix code style
	@echo "$(BLUE)Fixing code style...$(NC)"
	docker-compose -f docker-compose.yml -f docker-compose.local.yml exec php composer cs-fix

cs-check: ## Check code style
	@echo "$(BLUE)Checking code style...$(NC)"
	docker-compose -f docker-compose.yml -f docker-compose.local.yml exec php composer cs-check

shell-php: ## Enter the PHP container
	docker-compose -f docker-compose.yml -f docker-compose.local.yml exec php bash

shell-db: ## Enter the database container
	docker-compose -f docker-compose.yml -f docker-compose.local.yml exec database mysql -u patterns -ppatterns123 patterns_zone

status: ## Show services status
	@echo "$(BLUE)Services status:$(NC)"
	docker-compose -f docker-compose.yml -f docker-compose.local.yml ps

# Development commands
dev-setup: build up install ## Full development setup
	@echo "$(GREEN)Setup complete!$(NC)"
	@echo "$(YELLOW)Available URLs:$(NC)"
	@echo "  PHP: http://localhost:8000"
	@echo "  Database: localhost:3307"
	@echo "  Redis: localhost:6379"
	@echo "  Nginx: http://localhost:8080"

# Commands for future languages
setup-python: ## Python setup (future)
	@echo "$(YELLOW)Python support will be added in the future$(NC)"

setup-java: ## Java setup (future)
	@echo "$(YELLOW)Java support will be added in the future$(NC)"

setup-node: ## Node.js setup (future)
	@echo "$(YELLOW)Node.js support will be added in the future$(NC)"

setup-go: ## Go setup (future)
	@echo "$(YELLOW)Go support will be added in the future$(NC)"

setup-csharp: ## C# setup (future)
	@echo "$(YELLOW)C# support will be added in the future$(NC)"
