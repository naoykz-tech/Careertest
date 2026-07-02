# PHP 8.4 (最新) 開発用イメージ
FROM php:8.4-cli

# Laravel + MySQL に必要な拡張とツール
RUN apt-get update && apt-get install -y \
        git unzip libzip-dev \
    && docker-php-ext-install pdo_mysql zip \
    && rm -rf /var/lib/apt/lists/*

# Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

# 起動時: 依存導入 → DB待機 → マイグレーション&シード → 開発サーバ起動
CMD ["sh", "-c", "\
    [ -f vendor/autoload.php ] || composer install --no-interaction --prefer-dist; \
    until php -r 'new PDO(\"mysql:host=db;port=3306\", \"careertest\", \"secret\");' 2>/dev/null; do echo 'waiting for db...'; sleep 2; done; \
    php artisan migrate --force --seed; \
    php artisan serve --host=0.0.0.0 --port=8000\
"]

EXPOSE 8000
