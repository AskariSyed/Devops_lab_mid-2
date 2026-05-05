FROM php:8.2-apache
COPY . /var/www/html/
RUN chown -R www-data:www-data /var/www/html \
 && a2enmod rewrite
 # in Dockerfile
RUN echo "ServerName localhost" > /etc/apache2/conf-available/servername.conf \
 && a2enconf servername
EXPOSE 80
CMD ["apache2-foreground"]