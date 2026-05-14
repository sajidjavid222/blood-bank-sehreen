# Single-image PHP + Apache for Render / any Docker host.
# DB credentials come from env vars (DB_HOST, DB_USER, DB_PASS, DB_NAME)
# which Render lets you set in the dashboard.

FROM php:8.2-apache

# MySQL driver
RUN docker-php-ext-install mysqli

# App code into Apache's webroot
COPY . /var/www/html/

# Render injects PORT (usually 10000). Default to 80 for local docker run.
ENV PORT=80
EXPOSE 80

# Rewrite Apache's listen port to ${PORT} at container start, then run Apache.
CMD bash -c "sed -i \"s/Listen 80/Listen \${PORT}/g\" /etc/apache2/ports.conf && \
    sed -i \"s/\*:80/\*:\${PORT}/g\" /etc/apache2/sites-available/*.conf && \
    apache2-foreground"
