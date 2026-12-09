# Magang — Sistem Manajemen Aset (Laravel 11 + Filament 3)
# Deploy: Render Web Service (Docker, Free) + SQLite.
# Database SQLite di /var/www/html/database/database.sqlite (ephemeral di
# Render Free — data ke-reset kalau service restart/redeploy, sama seperti eLMS).
# Seed jalan di entrypoint (runtime, bukan build) supaya env Render tersedia.
FROM php:8.2-apache

# Apache: DocumentRoot -> public, mod_rewrite untuk Laravel.
ENV APACHE_DOCUMENT_ROOT=/var/www/html/public

RUN apt-get update && apt-get install -y --no-install-recommends \
        git unzip curl ca-certificates \
        libzip-dev libicu-dev libpng-dev libonig-dev libxml2-dev libsqlite3-dev \
    && docker-php-ext-install -j$(nproc) \
        pdo_sqlite gd zip intl bcmath mbstring exif pcntl \
    && a2enmod rewrite \
    && sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf \
    && sed -ri -e 's!/var/www/!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/apache2.conf /etc/apache2/conf-available/*.conf \
    && rm -rf /var/lib/apt/lists/*

# Node 20 + Yarn (repo ini pakai yarn.lock) untuk build aset Vite/Filament.
RUN curl -fsSL https://deb.nodesource.com/setup_20.x | bash - \
    && apt-get install -y --no-install-recommends nodejs \
    && npm install -g yarn \
    && rm -rf /var/lib/apt/lists/*

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

COPY . /var/www/html

# Install SEMUA dependensi (termasuk dev): seeder butuh Faker
# (fakerphp/faker ada di require-dev), dan seed jalan di runtime.
# Untuk aplikasi demo ini tidak masalah; APP_DEBUG tetap false di Render.
RUN composer install --optimize-autoloader --no-interaction --no-progress \
    && yarn install --frozen-lockfile --non-interactive \
    && yarn build \
    && chown -R www-data:www-data storage bootstrap/cache \
    && chmod -R 775 storage bootstrap/cache

COPY docker-entrypoint.sh /usr/local/bin/docker-entrypoint.sh
RUN chmod +x /usr/local/bin/docker-entrypoint.sh

EXPOSE 80

CMD ["docker-entrypoint.sh"]
