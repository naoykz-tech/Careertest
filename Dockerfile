# Laravel Dockerfile

FROM php:8.1-fpm

WORKDIR /app

# システムパッケージの更新とインストール
RUN apt-get update && apt-get install -y \
    git \
    curl \
    libpng-dev \
    libjpeg-dev \
    libfreetype6-dev \
    libonig-dev \
    libxml2-dev \
    zip \
    unzip \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j$(nproc) gd \
    && docker-php-ext-install pdo pdo_mysql mbstring exif pcntl bcmath xml

# Composer のインストール
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Laravel ファイルのコピー
COPY backend /app

# 環境ファイルの設定
RUN cp .env.example .env || echo "No .env.example"

# 依存関係のインストール
RUN composer install --no-interaction --prefer-dist

# キャッシュクリア
RUN php artisan config:cache

EXPOSE 8000

CMD ["php", "artisan", "serve", "--host=0.0.0.0"]
