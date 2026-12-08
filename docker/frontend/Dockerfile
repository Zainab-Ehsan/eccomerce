
# Nginx Alpine base image
FROM nginx:alpine

# Update Alpine packages to patched versions
RUN apk update \
    && apk upgrade --no-cache \
    && rm -rf /var/cache/apk/*

# Set working directory
WORKDIR /var/www/html

# Copy Laravel public assets
COPY public/ /var/www/html/public/

# Copy Nginx configuration
COPY docker/frontend/nginx.conf /etc/nginx/conf.d/default.conf

# Expose HTTP port
EXPOSE 80
