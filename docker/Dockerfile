FROM php:8.2-apache

# Enable Apache modules
RUN a2enmod rewrite headers

# Install additional PHP extensions if needed
RUN docker-php-ext-install opcache

# Set working directory
WORKDIR /var/www/html

# Copy Apache virtual host configuration
COPY apache-vhost.conf /etc/apache2/sites-available/000-default.conf

# Set proper permissions
RUN chown -R www-data:www-data /var/www/html && \
    chmod -R 755 /var/www/html

# Expose port 80
EXPOSE 80

# Start Apache
CMD ["apache2-foreground"]

