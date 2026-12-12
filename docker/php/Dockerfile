# ---- Node build stage ----
FROM node:22-alpine AS node-build

WORKDIR /app

COPY src/package.json src/package-lock.json* ./
RUN npm ci --ignore-scripts

COPY src/resources ./resources
COPY src/vite.config.js ./
COPY src/public ./public

RUN npm run build

# ---- PHP stage ----
FROM php:8.3-fpm

WORKDIR /var/www

RUN apt-get update && apt-get install -y \
    git \
    curl \
    unzip \
    libzip-dev \
    libonig-dev \
    libxml2-dev \
    && docker-php-ext-install \
    pdo_mysql \
    mbstring \
    bcmath \
    zip \
    dom \
    pcntl \
    && rm -rf /var/lib/apt/lists/*

RUN pecl install redis \
    && docker-php-ext-enable redis

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Copy application source (without vendor — installed below)
COPY src /var/www

# Overlay Vite build output into the app
COPY --from=node-build /app/public/build /var/www/public/build

RUN composer install --optimize-autoloader --no-interaction

# Keep a snapshot of public/ so the entrypoint can populate the shared volume
RUN cp -r /var/www/public /var/www/public_snapshot

COPY docker/php/entrypoint.sh /usr/local/bin/entrypoint.sh
RUN sed -i 's/\r$//' /usr/local/bin/entrypoint.sh \
    && chmod +x /usr/local/bin/entrypoint.sh

EXPOSE 9000

ENTRYPOINT ["/usr/local/bin/entrypoint.sh"]
CMD ["php-fpm"]
