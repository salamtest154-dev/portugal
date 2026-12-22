FROM php:8.2-apache
WORKDIR /var/www/html
COPY . .
# اجعل Apache يستمع على المنفذ 8080
RUN sed -i 's/Listen 80/Listen 8080/g' /etc/apache2/ports.conf && \
    sed -i 's/:80>/:8080>/g' /etc/apache2/sites-available/000-default.conf
EXPOSE 8080
