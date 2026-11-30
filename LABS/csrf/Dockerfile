FROM php:8.2.35

RUN apt-get update \
    && apt-get install -y libpq-dev \
    && docker-php-ext-install pdo pdo_pgsql pgsql

WORKDIR /var/www/html
COPY . .

ARG DOCKER_APP_HOST
ARG DOCKER_APP_PORT

EXPOSE ${DOCKER_APP_PORT}
CMD sh -c "php -S ${DOCKER_APP_HOST}:${DOCKER_APP_PORT} -t lab_src"