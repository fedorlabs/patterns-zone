# PHP Dockerfile для Design Patterns Demo
FROM php:8.2-fpm

# Установка системных зависимостей
RUN apt-get update && apt-get install -y \
    git \
    curl \
    libpng-dev \
    libonig-dev \
    libxml2-dev \
    libzip-dev \
    zip \
    unzip \
    nodejs \
    npm \
    && rm -rf /var/lib/apt/lists/*

# Установка PHP расширений
RUN docker-php-ext-install \
    pdo_mysql \
    mbstring \
    exif \
    pcntl \
    bcmath \
    gd \
    zip

# Установка Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Установка рабочей директории
WORKDIR /var/www/html

# Копирование файлов проекта
COPY . .

# Установка зависимостей
RUN composer install --no-dev --optimize-autoloader

# Создание директорий для хранения данных
RUN mkdir -p storage/logs storage/cache storage/sessions

# Установка прав доступа
RUN chown -R www-data:www-data storage
RUN chmod -R 755 storage

# Настройка PHP
RUN echo "memory_limit = 256M" >> /usr/local/etc/php/conf.d/custom.ini
RUN echo "max_execution_time = 300" >> /usr/local/etc/php/conf.d/custom.ini
RUN echo "upload_max_filesize = 64M" >> /usr/local/etc/php/conf.d/custom.ini
RUN echo "post_max_size = 64M" >> /usr/local/etc/php/conf.d/custom.ini

# Открытие порта
EXPOSE 8000

# Команда по умолчанию
CMD ["php", "-S", "0.0.0.0:8000", "-t", "public"]
