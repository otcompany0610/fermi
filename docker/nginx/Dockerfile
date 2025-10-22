# Production Nginx for Laravel
# TLS termination is handled by AWS (outside this container)

FROM nginx:1.27-alpine

# Remove default site config
RUN rm -f /etc/nginx/conf.d/default.conf

# App directory (should be mounted as a volume)
WORKDIR /var/www/html

# Copy Laravel site config
COPY laravel.conf /etc/nginx/conf.d/default.conf

# Send logs to stdout/stderr for Docker
RUN ln -sf /dev/stdout /var/log/nginx/access.log \
    && ln -sf /dev/stderr /var/log/nginx/error.log

EXPOSE 80

# Run Nginx in foreground
CMD ["nginx", "-g", "daemon off;"]
