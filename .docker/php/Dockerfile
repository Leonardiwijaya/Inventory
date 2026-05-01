#FROM php:8.2-fpm
#
## Set working directory
#WORKDIR /var/www
#
## Install system dependencies
#RUN apt-get update && apt-get install -y \
#    git \
#    curl \
#    unzip \
#    zip \
#    libpq-dev \
#    libzip-dev \
#    libpng-dev \
#    libonig-dev \
#    libxml2-dev
#
## Install PHP extensions
#RUN docker-php-ext-install \
#    pdo \
#    pdo_pgsql \
#    mbstring \
#    zip \
#    exif \
#    pcntl
#
## Install Composer
#COPY --from=composer:latest /usr/bin/composer /usr/bin/composer
#
## (optional) set permission biar aman
#RUN chown -R www-data:www-data /var/www
#
## Expose port php-fpm
#EXPOSE 9000
#
#CMD ["php-fpm"]

FROM php:8.3-cli

# Set working directory
WORKDIR /var/www

# Install system dependencies
RUN apt-get update
RUN apt-get install -y \
    git \
    curl \
    unzip \
    zip \
    libpq-dev \
    libzip-dev \
    libpng-dev \
    libonig-dev \
    libxml2-dev

# Install PHP extensions
RUN docker-php-ext-install \
    pdo \
    pdo_pgsql \
    mbstring \
    zip \
    exif \
    pcntl

# Install Redis extension (phpredis)
RUN pecl install redis \
    && docker-php-ext-enable redis

# Install Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Expose port Laravel dev server
EXPOSE 8000

# Run Laravel dev server
CMD php artisan serve --host=0.0.0.0 --port=8000
