FROM php:8.3-fpm-alpine

# Instalar Nginx y extensiones MySQL
RUN apk add --no-cache nginx

# Instalar extensiones PHP necesarias
RUN docker-php-ext-install mysqli pdo pdo_mysql

# Crear directorios necesarios para el funcionamiento de Nginx y PHP-FPM
RUN mkdir -p /var/log/nginx && \
    mkdir -p /var/www/html && \
    mkdir -p /run/nginx

# Configurar Nginx para trabajar con PHP
COPY nginx.conf /etc/nginx/nginx.conf

# Script de inicio para iniciar Nginx y PHP-FPM
COPY start.sh /start.sh
RUN chmod +x /start.sh

# Exponer el puerto 80
EXPOSE 80

# Comando para iniciar ambos servicios
CMD ["/start.sh"]