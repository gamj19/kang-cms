FROM php:8.4-apache-trixie

RUN apt-get update \
    && apt-get install -y --no-install-recommends \
        libavif-dev libjpeg62-turbo-dev libpng-dev libwebp-dev libzip-dev \
    && docker-php-ext-configure gd --with-avif --with-jpeg --with-webp \
    && docker-php-ext-install -j"$(nproc)" gd zip \
    && rm -rf /var/lib/apt/lists/* \
    && a2enmod rewrite \
    && chown root:root /var/www/html \
    && chmod 0755 /var/www/html

WORKDIR /var/www/html

COPY --chmod=0644 index.php install.php ./
COPY --chown=www-data:www-data --chmod=0644 .htaccess ./
COPY --chmod=0755 kang-kernel/ ./kang-kernel/
COPY --chmod=0755 kang-languages/ ./kang-languages/
COPY --chmod=0755 kang-plugins/ ./kang-plugins/
COPY --chmod=0755 kang-themes/ ./kang-themes/
COPY --chown=www-data:www-data --chmod=0644 kang-content/.keep ./kang-content/.keep
COPY --chmod=0644 LICENSE /usr/local/share/doc/kang/LICENSE

RUN chown www-data:www-data kang-content && chmod 0755 kang-content
