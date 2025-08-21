FROM php:8.3-cli

# Installer dépendances nécessaires
RUN apt-get update && apt-get install -y \
    git unzip libpq-dev libzip-dev zip \
    && docker-php-ext-install pdo pdo_mysql

# Installer Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /app

# Copier le code Symfony
COPY . /app

# Installer les dépendances Symfony
RUN composer install --no-interaction --prefer-dist --optimize-autoloader

EXPOSE 8000

# Démarrer Symfony avec le serveur PHP intégré
CMD ["php", "-S", "0.0.0.0:8000", "-t", "public"]
