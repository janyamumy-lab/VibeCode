FROM php:8.2-cli

# Install mysqli extension (required for all DB calls)
RUN docker-php-ext-install mysqli pdo pdo_mysql && \
    docker-php-ext-enable mysqli

WORKDIR /app

COPY . .

# Railway injects $PORT at runtime
CMD ["sh", "-c", "php -S 0.0.0.0:${PORT:-8080}"]
