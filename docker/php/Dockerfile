FROM php:8.3-fpm-alpine

ARG UID=1000
ARG GID=1000

RUN apk add --no-cache \
    bash \
    curl \
    git \
    unzip \
    icu-libs \
    libzip \
    oniguruma \
    poppler-utils \
    && apk add --no-cache --virtual .build-deps \
    $PHPIZE_DEPS \
    icu-dev \
    libzip-dev \
    oniguruma-dev \
    linux-headers \
    && docker-php-ext-configure intl \
    && docker-php-ext-install -j"$(nproc)" \
    pdo_mysql \
    mbstring \
    intl \
    bcmath \
    opcache \
    zip \
    && apk del .build-deps \
    && rm -rf /tmp/* /var/cache/apk/*

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

COPY docker/php/php.ini /usr/local/etc/php/conf.d/99-gocpns.ini

RUN addgroup -g "${GID}" -S gocpns \
    && adduser -u "${UID}" -S -G gocpns -h /home/gocpns -s /bin/bash gocpns \
    && sed -i 's/^user = .*/user = gocpns/' /usr/local/etc/php-fpm.d/www.conf \
    && sed -i 's/^group = .*/group = gocpns/' /usr/local/etc/php-fpm.d/www.conf \
    && sed -i 's/^;clear_env = .*/clear_env = no/' /usr/local/etc/php-fpm.d/www.conf \
    && mkdir -p /var/www/html /home/gocpns/.composer \
    && chown -R gocpns:gocpns /var/www/html /home/gocpns

WORKDIR /var/www/html

USER gocpns

EXPOSE 9000

CMD ["php-fpm"]
