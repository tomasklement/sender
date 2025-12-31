# Pull the official Composer image
FROM composer:2.9.2 AS composer

FROM php:8.4-apache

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