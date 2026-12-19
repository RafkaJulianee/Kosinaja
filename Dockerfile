FROM php:8.3-cli-bookworm

# Install system dependencies & PHP extensions for Laravel
RUN apt-get update && apt-get install -y --no-install-recommends \
    git \
    curl \
    unzip \
    libpng-dev \
    libjpeg62-turbo-dev \
    libfreetype6-dev \
    libicu-dev \
    libzip-dev \
    libxml2-dev \
    libsqlite3-dev \
    default-mysql-client \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j$(nproc) \
        pdo \
        pdo_mysql \
        pdo_sqlite \
        bcmath \
        intl \
        gd \
        zip \
        exif \
    && rm -rf /var/lib/apt/lists/*

# Install Node.js 20 (for Vite build)
RUN curl -fsSL https://deb.nodesource.com/setup_20.x | bash - \
    && apt-get install -y --no-install-recommends nodejs \
    && rm -rf /var/lib/apt/lists/*

# Install Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /app

# Copy composer files first for better Docker layer caching
COPY composer.json composer.lock ./
ENV COMPOSER_ALLOW_SUPERUSER=1 COMPOSER_FUND=0
RUN composer install --no-dev --optimize-autoloader --no-scripts --no-interaction

# Copy package files & install npm dependencies
COPY package.json package-lock.json* ./
RUN npm install --no-audit --no-fund

# Copy full application source
COPY . .

# Run Laravel package discovery & Vite production build
RUN composer dump-autoload --optimize \
    && npm run build \
    && mkdir -p storage/framework/cache storage/framework/sessions storage/framework/views storage/app/public bootstrap/cache \
    && chmod -R 775 storage bootstrap/cache

EXPOSE 8080

CMD ["sh", "-c", "php artisan migrate --force || true; php -S 0.0.0.0:${PORT:-8080} -t public"]
