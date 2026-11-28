FROM php:8.6-fpm-alpine

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/app

RUN apk update && apk add \
    linux-headers \
    vim \
    git \
    libzip-dev \
    icu-dev \
    zip \
    make \
    curl-dev \
    gmp-dev \
    oniguruma-dev \
    libpq \
    postgresql-dev

COPY infrastructure/dev/configurations/php-fpm/php-fpm.conf /usr/local/etc/php-fpm.conf
COPY infrastructure/dev/configurations/php/configuration/php.ini /usr/local/etc/php/php.ini
COPY infrastructure/dev/configurations/php/configuration/opcache.ini /usr/local/etc/php/conf.d

RUN docker-php-ext-configure pgsql -with-pgsql=/usr/local/pgsql

RUN docker-php-ext-install \
    pdo_pgsql \
    zip \
    bcmath \
    intl \
    mbstring \
    curl \
    gmp

RUN apk add --no-cache --virtual .production-deps $PHPIZE_DEPS

# APCu 5.1.28 (latest release) does not compile against PHP 8.6, and PHP 8.6 images no longer ship PECL.
# Build a pinned upstream commit until APCu 5.1.29 is released.
ARG APCU_REF=cafbd6c5a47f15c85bb9c5a355478639a3538f36
RUN mkdir /tmp/apcu \
    && curl -fsSL "https://github.com/krakjoe/apcu/archive/${APCU_REF}.tar.gz" | tar xz -C /tmp/apcu --strip-components=1 \
    && cd /tmp/apcu \
    && phpize \
    && ./configure \
    && make -j"$(nproc)" \
    && make install \
    && docker-php-ext-enable apcu \
    && rm -rf /tmp/apcu

RUN adduser -s /bin/ash -u 1000 -D project_user project_user

RUN touch /var/log/php-fpm.error.log
RUN touch /var/log/php-fpm.access.log

RUN chown -R project_user:project_user /var/log/php-fpm.error.log /var/log/php-fpm.access.log

USER project_user

CMD ["php-fpm"]
