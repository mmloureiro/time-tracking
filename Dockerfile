FROM php:8.3-fpm

# Install dependencies
RUN apt-get update && apt-get install -y \
    libpq-dev \
    libzip-dev \
    libicu-dev \
    libpng-dev \
    zip \
    unzip \
    git \
    && docker-php-ext-install pdo pdo_pgsql intl zip gd

# Install Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Set working directory
WORKDIR /var/www/html

# Create user to avoid root permission issues
ARG USER_ID=1000
ARG GROUP_ID=1000

RUN groupadd -f -g $GROUP_ID appuser && \
    useradd -u $USER_ID -g $GROUP_ID -m appuser

USER appuser
