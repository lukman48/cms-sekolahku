FROM php:8.5-apache

RUN apt-get update && apt-get install -y --no-install-recommends \
        libpng-dev libjpeg-dev libfreetype6-dev libzip-dev libonig-dev libicu-dev unzip \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install pdo_mysql mysqli gd zip mbstring intl exif bcmath \
    && a2enmod rewrite headers expires deflate \
    && rm -rf /var/lib/apt/lists/*

# DocumentRoot CI4: hanya public/ yang terekspos.
RUN sed -ri 's!/var/www/html!/var/www/html/public!g' \
        /etc/apache2/sites-available/000-default.conf \
        /etc/apache2/apache2.conf

# Apache mengabaikan .htaccess di luar DocumentRoot kecuali AllowOverride.
RUN printf '<Directory /var/www/html>\n    AllowOverride All\n    Require all granted\n</Directory>\n' \
        > /etc/apache2/conf-available/cms-sekolahku.conf \
    && a2enconf cms-sekolahku

COPY --from=composer:2 /usr/bin/composer /usr/local/bin/composer

WORKDIR /var/www/html
COPY . .

RUN composer install --no-dev --no-interaction --prefer-dist --optimize-autoloader \
    && mkdir -p writable/cache writable/debugbar writable/logs writable/session \
        writable/tmp writable/uploads writable/themes \
    && chown -R www-data:www-data writable
