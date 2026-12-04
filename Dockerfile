# Composer binary, copied into the stages that need it
FROM composer:2.9.2 AS composer

# --- base: shared by all stages (PHP + Apache serving public/) ---
FROM php:8.4-apache AS base

# Custom vhost with DocumentRoot in public/ (has .htaccess, needs mod_rewrite);
# global ServerName silences the "Could not reliably determine..." warning
COPY 000-default.conf /etc/apache2/sites-available/000-default.conf
RUN a2enmod rewrite \
    && echo 'ServerName localhost' > /etc/apache2/conf-available/servername.conf \
    && a2enconf servername

# --- vendor: production dependencies, installed on the same PHP as prod runs ---
FROM base AS vendor

RUN apt-get update && apt-get install -y --no-install-recommends \
    unzip \
    && rm -rf /var/lib/apt/lists/*

COPY --from=composer /usr/bin/composer /usr/local/bin/composer

WORKDIR /app

# Dependencies first: this layer is rebuilt only when composer.json/lock change
COPY composer.json composer.lock ./
RUN composer install --no-dev --no-interaction --no-progress --prefer-dist --no-autoloader --no-scripts

COPY . .
RUN composer dump-autoload --no-dev --optimize --classmap-authoritative

# --- dev: source mounted from the host, see compose.yaml (target: dev) ---
FROM base AS dev

# Packages needed by Composer (zip, unzip, git)
RUN apt-get update && apt-get install -y --no-install-recommends \
    zip \
    unzip \
    git \
    && rm -rf /var/lib/apt/lists/*

COPY --from=composer /usr/bin/composer /usr/local/bin/composer

# --- prod (default target, must stay last): code baked in, non-root, mail via msmtp ---
FROM base AS prod

RUN apt-get update && apt-get install -y --no-install-recommends \
    msmtp \
    ca-certificates \
    && rm -rf /var/lib/apt/lists/*

# Production php.ini; mail() goes through msmtp (configured by a mounted /etc/msmtprc)
RUN cp "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini" \
    && echo 'sendmail_path = "/usr/bin/msmtp -t"' > "$PHP_INI_DIR/conf.d/mail.ini"

# Port 8080 (a non-root user cannot bind 80); no access log, URLs contain the password
RUN a2disconf other-vhosts-access-log \
    && sed -i 's/^Listen 80$/Listen 8080/' /etc/apache2/ports.conf \
    && sed -i -e 's/<VirtualHost \*:80>/<VirtualHost *:8080>/' -e '/CustomLog/d' \
       /etc/apache2/sites-available/000-default.conf

# Code is owned by root, so the app user can read it but not modify it
COPY --from=vendor /app /var/www/html

USER www-data

EXPOSE 8080
