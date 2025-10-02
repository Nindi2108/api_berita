#gunakan image resmi php dengan versi 8.3 dan apache
FROM php:8.3-apache

#install depedensi mysql 
RUN docker-php-ext-install mysqli pdo pdo_mysql

#salin sourcode ke dalam container
COPY src/ /var/www/html/

#expose port apache 80
EXPOSE 80