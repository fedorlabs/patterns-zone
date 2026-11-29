# PHP Dockerfile for the Design Patterns Demo
FROM php:8.5-fpm

# Install system dependencies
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

# Install PHP extensions
RUN docker-php-ext-install \
    pdo_mysql \
    mbstring \
    exif \
    pcntl \
    bcmath \
    gd \
    zip

# Install Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Set the working directory
WORKDIR /var/www/html

# Copy project files
COPY . .

# Install dependencies
RUN composer install --no-dev --optimize-autoloader

# Create storage directories
RUN mkdir -p storage/logs storage/cache storage/sessions

# Set permissions
RUN chown -R www-data:www-data storage
RUN chmod -R 755 storage

# Configure PHP
RUN echo "memory_limit = 256M" >> /usr/local/etc/php/conf.d/custom.ini
RUN echo "max_execution_time = 300" >> /usr/local/etc/php/conf.d/custom.ini
RUN echo "upload_max_filesize = 64M" >> /usr/local/etc/php/conf.d/custom.ini
RUN echo "post_max_size = 64M" >> /usr/local/etc/php/conf.d/custom.ini

# Expose the port
EXPOSE 8000

# Default command
CMD ["php", "-S", "0.0.0.0:8000", "-t", "public"]
