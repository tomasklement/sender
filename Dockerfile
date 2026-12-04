# Pull the official Composer image
FROM composer:2.9.2 AS composer

# --- vendor: production dependencies only ---
FROM composer AS vendor
WORKDIR /app
COPY . .
RUN composer install --no-dev --no-interaction --no-progress --prefer-dist --optimize-autoloader

# --- prod: code baked into the image, non-root friendly (port 8080), mail via msmtp ---
FROM php:8.4-apache AS prod

RUN apt-get update && apt-get install -y --no-install-recommends \
    msmtp \
    ca-certificates \
    && rm -rf /var/lib/apt/lists/*

# Production php.ini; mail() goes through msmtp (configured by a mounted /etc/msmtprc)
RUN cp "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini" \
    && echo 'sendmail_path = "/usr/bin/msmtp -t"' > "$PHP_INI_DIR/conf.d/mail.ini"

COPY 000-default.conf /etc/apache2/sites-available/000-default.conf

# Port 8080 (a non-root user cannot bind 80); no access log, URLs contain the password
RUN a2enmod rewrite \
    && a2disconf other-vhosts-access-log \
    && sed -i 's/^Listen 80$/Listen 8080/' /etc/apache2/ports.conf \
    && sed -i -e 's/<VirtualHost \*:80>/<VirtualHost *:8080>/' -e '/CustomLog/d' \
       /etc/apache2/sites-available/000-default.conf

COPY --from=vendor /app /var/www/html

EXPOSE 8080

# --- dev (default target, must stay last): source mounted from the host, see compose.yaml ---
FROM php:8.4-apache AS dev

# Install development packages often needed by Composer (zip, unzip, git)
RUN apt-get update && apt-get install -y \
    zip \
    unzip \
    git \
    && rm -rf /var/lib/apt/lists/*

# Copy the Composer binary from the composer image into your php image
COPY --from=composer /usr/bin/composer /usr/local/bin/composer

# Copy your custom Apache virtual host configuration, needed because whe have .htaccess in src/public
COPY 000-default.conf /etc/apache2/sites-available/000-default.conf

# Enable the Apache rewrite module (needed for .htaccess)
RUN a2enmod rewrite
