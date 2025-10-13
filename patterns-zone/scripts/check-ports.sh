#!/bin/bash

# Скрипт для проверки занятых портов
# Patterns Zone - Multi-Language Design Patterns Demo

set -e

# Цвета для вывода
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
BLUE='\033[0;34m'
NC='\033[0m' # No Color

# Функция для проверки порта
check_port() {
    local port=$1
    local service=$2
    
    if lsof -i :$port > /dev/null 2>&1; then
        echo -e "${RED}❌ Порт $port занят ($service)${NC}"
        return 1
    else
        echo -e "${GREEN}✅ Порт $port свободен ($service)${NC}"
        return 0
    fi
}

# Функция для поиска свободных портов
find_free_port() {
    local start_port=$1
    local service=$2
    
    for port in $(seq $start_port $((start_port + 10))); do
        if ! lsof -i :$port > /dev/null 2>&1; then
            echo -e "${GREEN}✅ Найден свободный порт $port для $service${NC}"
            return $port
        fi
    done
    
    echo -e "${RED}❌ Не удалось найти свободный порт для $service${NC}"
    return 1
}

# Основная функция проверки
main() {
    echo -e "${BLUE}🔍 Проверка портов для Patterns Zone${NC}"
    echo ""
    
    # Порты по умолчанию
    local ports=(
        "8000:PHP"
        "8001:Python"
        "8002:Java"
        "8003:Node.js"
        "8004:Go"
        "8005:C#"
        "3306:MySQL"
        "6379:Redis"
        "80:HTTP"
        "443:HTTPS"
    )
    
    local occupied_ports=()
    local free_ports=()
    
    echo -e "${YELLOW}Проверка стандартных портов:${NC}"
    echo ""
    
    for port_info in "${ports[@]}"; do
        IFS=':' read -r port service <<< "$port_info"
        if check_port $port $service; then
            free_ports+=("$port:$service")
        else
            occupied_ports+=("$port:$service")
        fi
    done
    
    echo ""
    echo -e "${YELLOW}📊 Результаты проверки:${NC}"
    echo -e "${GREEN}Свободные порты: ${#free_ports[@]}${NC}"
    echo -e "${RED}Занятые порты: ${#occupied_ports[@]}${NC}"
    
    if [ ${#occupied_ports[@]} -gt 0 ]; then
        echo ""
        echo -e "${YELLOW}🔧 Рекомендации:${NC}"
        echo ""
        
        # Поиск альтернативных портов
        echo -e "${BLUE}Поиск альтернативных портов:${NC}"
        
        for port_info in "${occupied_ports[@]}"; do
            IFS=':' read -r port service <<< "$port_info"
            case $service in
                "PHP")
                    find_free_port 9000 "PHP (альтернатива)"
                    ;;
                "Python")
                    find_free_port 9001 "Python (альтернатива)"
                    ;;
                "Java")
                    find_free_port 9002 "Java (альтернатива)"
                    ;;
                "Node.js")
                    find_free_port 9003 "Node.js (альтернатива)"
                    ;;
                "Go")
                    find_free_port 9004 "Go (альтернатива)"
                    ;;
                "C#")
                    find_free_port 9005 "C# (альтернатива)"
                    ;;
                "MySQL")
                    find_free_port 3307 "MySQL (альтернатива)"
                    ;;
                "Redis")
                    find_free_port 6380 "Redis (альтернатива)"
                    ;;
                "HTTP")
                    find_free_port 8080 "HTTP (альтернатива)"
                    ;;
                "HTTPS")
                    find_free_port 8443 "HTTPS (альтернатива)"
                    ;;
            esac
        done
        
        echo ""
        echo -e "${YELLOW}💡 Решения:${NC}"
        echo "1. Используйте docker-compose.override.yml для изменения портов"
        echo "2. Остановите конфликтующие сервисы"
        echo "3. Используйте переменные окружения:"
        echo "   export PHP_PORT=9000"
        echo "   export DB_PORT=3307"
        echo "   export REDIS_PORT=6380"
        echo ""
        echo -e "${BLUE}Пример запуска с альтернативными портами:${NC}"
        echo "PHP_PORT=9000 DB_PORT=3307 REDIS_PORT=6380 make up-php"
    else
        echo ""
        echo -e "${GREEN}🎉 Все порты свободны! Можно запускать:${NC}"
        echo "make up-php"
    fi
}

# Обработка аргументов
case "${1:-}" in
    --help|-h)
        echo "Использование: $0 [опции]"
        echo ""
        echo "Опции:"
        echo "  --help, -h     Показать эту справку"
        echo "  --quiet, -q    Тихий режим (только результат)"
        echo ""
        exit 0
        ;;
    --quiet|-q)
        QUIET=true
        ;;
esac

# Запуск проверки
main
