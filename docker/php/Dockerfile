FROM php:8.3-fpm-alpine

# Installer les dépendances système essentielles
RUN apk add --no-cache \
    git \
    curl \
    libpng-dev \
    libxml2-dev \
    zip \
    unzip \
    icu-dev \
    postgresql-dev \
    oniguruma-dev \
    freetype-dev \
    libjpeg-turbo-dev \
    libzip-dev

# Installer les extensions PHP essentielles pour Symfony
RUN docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j$(nproc) \
        pdo \
        pdo_pgsql \
        intl \
        mbstring \
        xml \
        zip \
        gd

# Installer Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Créer l'utilisateur www-data s'il n'existe pas
RUN addgroup -g 1000 www-data 2>/dev/null || true \
    && adduser -u 1000 -G www-data -s /bin/sh -D www-data 2>/dev/null || true

# Définir le répertoire de travail
WORKDIR /var/www/html

# Changer les permissions
RUN chown -R www-data:www-data /var/www/html

# Exposer le port 9000 pour PHP-FPM
EXPOSE 9000

# Démarrer PHP-FPM
CMD ["php-fpm"]
