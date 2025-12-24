# Sử dụng PHP 8.4 để tương thích tốt nhất với các thư viện mới nhất
FROM php:8.4-fpm

# Cài đặt các thư viện hệ thống
RUN apt-get update && apt-get install -y \
    git \
    curl \
    libpng-dev \
    libonig-dev \
    libxml2-dev \
    zip \
    unzip \
    libzip-dev \
    libpq-dev

RUN apt-get clean && rm -rf /var/lib/apt/lists/*

# Cài đặt PHP extensions
RUN docker-php-ext-install pdo_mysql mbstring exif pcntl bcmath gd zip

# Cài đặt Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

WORKDIR /var/www

# Copy file cấu hình
COPY composer.json composer.lock ./

#Copy Config Nginx vào đúng chỗ
COPY docker/nginx/default.conf /etc/nginx/sites-enabled/default
# Xóa config mặc định của Nginx để tránh xung đột
RUN rm /etc/nginx/sites-enabled/default || true
COPY docker/nginx/default.conf /etc/nginx/conf.d/default.conf

# Cài đặt thư viện (Bỏ qua scripts và dev dependencies)
RUN composer install --no-interaction --no-scripts --no-autoloader --prefer-dist --no-dev --ignore-platform-reqs

# Copy toàn bộ mã nguồn
COPY . .

# XÓA CACHE CŨ TỪ MÁY LOCAL (Rất quan trọng để sửa lỗi PailServiceProvider)
RUN rm -f bootstrap/cache/*.php

# Chạy dump-autoload và thực hiện discovery các package hiện có
RUN composer dump-autoload --optimize --no-dev

# Cấp quyền cho storage và cache
RUN chown -R www-data:www-data /var/www/storage /var/www/bootstrap/cache

EXPOSE 9000
CMD ["php-fpm"]
