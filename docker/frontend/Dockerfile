FROM nginx:alpine

WORKDIR /var/www/html

COPY public/ /var/www/html/public/

COPY docker/frontend/nginx.conf /etc/nginx/conf.d/default.conf

EXPOSE 80