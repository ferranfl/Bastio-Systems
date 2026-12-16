# =============================================================
#  BastióSystems - Imagen de PHP-FPM (T1.9)
#  Imagen oficial + extensión pdo_pgsql para PostgreSQL (T2.3)
# =============================================================
FROM php:8.5-fpm-alpine

# libpq: necesaria para ejecutar la extensión.
# postgresql-dev: solo para compilarla; se elimina en el mismo paso.
RUN apk add --no-cache libpq \
    && apk add --no-cache --virtual .build-deps postgresql-dev \
    && docker-php-ext-install pdo_pgsql \
    && apk del .build-deps

# Configuración recomendada de producción + ajustes propios
RUN mv "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini"
COPY bastio.ini $PHP_INI_DIR/conf.d/zz-bastio.ini
