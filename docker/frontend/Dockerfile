
FROM nginx:alpine

RUN apk update \
    && apk upgrade --no-cache \
    && mkdir -p \
        /tmp/client_temp \
        /tmp/proxy_temp \
        /tmp/fastcgi_temp \
        /tmp/uwsgi_temp \
        /tmp/scgi_temp \
    && chown -R nginx:nginx \
        /var/cache/nginx \
        /var/log/nginx \
        /tmp \
    && rm -rf /var/cache/apk/*

WORKDIR /var/www/html

COPY --chown=nginx:nginx public/ /var/www/html/public/

COPY docker/frontend/nginx.conf /etc/nginx/nginx.conf

USER nginx

EXPOSE 8080

CMD ["nginx", "-g", "daemon off;"]
