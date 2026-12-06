# ==========================================
# Stage 1: Build frontend assets
# ==========================================
FROM node:22-alpine AS frontend

WORKDIR /app

COPY package.json package-lock.json ./
RUN npm ci

COPY . .
RUN npm run build


# ==========================================
# Stage 2: Laravel application
# ==========================================
FROM php:8.4-cli-bookworm AS app

# Install system dependencies and PHP extensions
RUN apt-get update && apt-get install -y --no-install-recommends \
    git \
    unzip \
    libpq-dev \
    libicu-dev \
    libzip-dev \
    && docker-php-ext-install \
    pdo_pgsql \
    intl \
    zip \
    bcmath \
    && rm -rf /var/lib/apt/lists/*

# Install Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

# Install PHP dependencies
COPY composer.json composer.lock ./

RUN composer install \
    --no-dev \
    --no-interaction \
    --prefer-dist \
    --optimize-autoloader \
    --no-scripts

# Copy Laravel source code
COPY . .

# Copy compiled frontend assets
COPY --from=frontend /app/public/build ./public/build

# Generate optimized autoload and Laravel package discovery
RUN composer dump-autoload --no-dev --optimize

# Prepare writable directories and the public storage symlink
RUN mkdir -p \
    storage/app/public \
    storage/framework/cache \
    storage/framework/sessions \
    storage/framework/views \
    bootstrap/cache \
    && php artisan storage:link \
    && chown -R www-data:www-data storage bootstrap/cache

# Railway provides PORT at runtime
EXPOSE 8080

USER www-data

# Run migrations and the demo seeder (idempotent) before serving.
# Set RESET_DB=true for ONE deploy to wipe all tables and re-seed (destructive); remove it afterwards.
CMD ["sh", "-c", "set -e; if [ \"$RESET_DB\" = \"true\" ]; then php artisan migrate:fresh --seed --force; else php artisan migrate --force; php artisan db:seed --force; fi; php artisan optimize; exec php artisan serve --host=0.0.0.0 --port=${PORT:-8080}"]
