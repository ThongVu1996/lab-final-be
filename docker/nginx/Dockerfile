FROM nginx:alpine

# Copy file cấu hình Nginx vào đúng chỗ của nó
COPY docker/nginx/default.conf /etc/nginx/conf.d/default.conf
# Nginx cũng cần truy cập vào thư mục public của Laravel để trả về file tĩnh (ảnh, css)
WORKDIR /var/www
COPY public /var/www/public
