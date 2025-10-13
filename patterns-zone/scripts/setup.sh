#!/bin/bash

# Patterns Zone Setup Script
# Multi-Language Design Patterns Demo

set -e

# Цвета для вывода
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
BLUE='\033[0;34m'
NC='\033[0m' # No Color

# Функция для вывода сообщений
print_message() {
    echo -e "${BLUE}[INFO]${NC} $1"
}

print_success() {
    echo -e "${GREEN}[SUCCESS]${NC} $1"
}

print_warning() {
    echo -e "${YELLOW}[WARNING]${NC} $1"
}

print_error() {
    echo -e "${RED}[ERROR]${NC} $1"
}

# Проверка зависимостей
check_dependencies() {
    print_message "Проверка зависимостей..."
    
    if ! command -v docker &> /dev/null; then
        print_error "Docker не установлен. Установите Docker и попробуйте снова."
        exit 1
    fi
    
    if ! command -v docker-compose &> /dev/null; then
        print_error "Docker Compose не установлен. Установите Docker Compose и попробуйте снова."
        exit 1
    fi
    
    if ! command -v make &> /dev/null; then
        print_warning "Make не установлен. Некоторые команды могут не работать."
    fi
    
    print_success "Все зависимости найдены!"
}

# Создание необходимых директорий
create_directories() {
    print_message "Создание директорий..."
    
    mkdir -p storage/logs
    mkdir -p storage/cache
    mkdir -p storage/sessions
    mkdir -p nginx/conf.d
    
    print_success "Директории созданы!"
}

# Настройка прав доступа
set_permissions() {
    print_message "Настройка прав доступа..."
    
    chmod +x scripts/*.sh
    chmod 755 storage/
    chmod 755 nginx/
    
    print_success "Права доступа настроены!"
}

# Сборка Docker образов
build_images() {
    print_message "Сборка Docker образов..."
    
    docker-compose build
    
    print_success "Docker образы собраны!"
}

# Запуск сервисов
start_services() {
    print_message "Запуск сервисов..."
    
    docker-compose up -d
    
    print_success "Сервисы запущены!"
}

# Ожидание готовности сервисов
wait_for_services() {
    print_message "Ожидание готовности сервисов..."
    
    # Ожидание базы данных
    print_message "Ожидание базы данных..."
    until docker-compose exec -T database mysqladmin ping -h localhost --silent; do
        sleep 1
    done
    
    # Ожидание PHP
    print_message "Ожидание PHP сервиса..."
    until curl -f http://localhost:8000 > /dev/null 2>&1; do
        sleep 1
    done
    
    print_success "Все сервисы готовы!"
}

# Установка зависимостей PHP
install_php_dependencies() {
    print_message "Установка PHP зависимостей..."
    
    docker-compose exec -T php composer install --no-dev --optimize-autoloader
    
    print_success "PHP зависимости установлены!"
}

# Запуск тестов
run_tests() {
    print_message "Запуск тестов..."
    
    docker-compose exec -T php composer test
    
    print_success "Тесты пройдены!"
}

# Показать информацию о доступе
show_access_info() {
    print_success "Настройка завершена!"
    echo ""
    echo -e "${GREEN}Доступные сервисы:${NC}"
    echo -e "  ${YELLOW}PHP Web Interface:${NC} http://localhost:8000"
    echo -e "  ${YELLOW}Database:${NC} localhost:3306"
    echo -e "  ${YELLOW}Redis:${NC} localhost:6379"
    echo ""
    echo -e "${GREEN}Полезные команды:${NC}"
    echo -e "  ${YELLOW}make logs${NC}          - Просмотр логов"
    echo -e "  ${YELLOW}make demo${NC}          - Запуск демонстрации"
    echo -e "  ${YELLOW}make test${NC}          - Запуск тестов"
    echo -e "  ${YELLOW}make shell-php${NC}     - Вход в PHP контейнер"
    echo -e "  ${YELLOW}make down${NC}          - Остановка сервисов"
    echo ""
    echo -e "${GREEN}Документация:${NC}"
    echo -e "  ${YELLOW}README.md${NC}          - Основная документация"
    echo -e "  ${YELLOW}php/README.md${NC}      - PHP документация"
}

# Основная функция
main() {
    echo -e "${BLUE}🎯 Patterns Zone Setup${NC}"
    echo -e "${BLUE}Multi-Language Design Patterns Demo${NC}"
    echo ""
    
    check_dependencies
    create_directories
    set_permissions
    build_images
    start_services
    wait_for_services
    install_php_dependencies
    run_tests
    show_access_info
}

# Обработка аргументов командной строки
case "${1:-}" in
    --help|-h)
        echo "Использование: $0 [опции]"
        echo ""
        echo "Опции:"
        echo "  --help, -h     Показать эту справку"
        echo "  --no-tests     Пропустить тесты"
        echo "  --no-build     Пропустить сборку образов"
        echo ""
        exit 0
        ;;
    --no-tests)
        SKIP_TESTS=true
        ;;
    --no-build)
        SKIP_BUILD=true
        ;;
esac

# Запуск основной функции
main
