# Sử dụng bản base đã build sẵn trên Harbor
ARG BASE_IMAGE_URL=harbor.local.thongdev.site/lab-final/php-8.4-base:latest

FROM ${BASE_IMAGE_URL}

WORKDIR /var/www

# Cài đặt thư viện PHP (tận dụng cache composer)
COPY composer.json composer.lock ./
RUN composer install --no-interaction --no-scripts --no-autoloader --prefer-dist --no-dev --ignore-platform-reqs

# Copy toàn bộ mã nguồn
COPY . .

# Xóa cache local và tối ưu autoload
RUN rm -f bootstrap/cache/*.php && \
    composer dump-autoload --optimize --no-dev

# Cấp quyền
RUN chown -R www-data:www-data /var/www/storage /var/www/bootstrap/cache

EXPOSE 9000
CMD ["php-fpm"]
