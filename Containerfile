FROM ubuntu:22.04

# Evitar preguntas interactivas y timezone
ENV DEBIAN_FRONTEND=noninteractive
ENV TZ=UTC

# Instalar dependencias en un solo RUN para reducir layers
RUN apt-get update && \
    apt-get install -y --no-install-recommends \
    apache2 \
    php \
    php-cli \
    libapache2-mod-php \
    openssl \
    ca-certificates \
    && apt-get clean \
    && rm -rf /var/lib/apt/lists/*

# Habilitar módulos de Apache
RUN a2enmod ssl rewrite php8.1

# Crear directorios necesarios
RUN mkdir -p /etc/apache2/ssl && \
    chown www-data:www-data /etc/apache2/ssl

# Copiar configuración de Apache
COPY apache/default-ssl.conf /etc/apache2/sites-available/default-ssl.conf

# Habilitar sitio SSL
RUN a2ensite default-ssl.conf && \
    a2dissite 000-default.conf

# Copiar scripts
COPY ssl/generate-certs.sh /usr/local/bin/
COPY ssl/start.sh /usr/local/bin/
RUN chmod +x /usr/local/bin/*.sh

# Copiar contenido web
COPY html/ /var/www/html/

# Dar permisos adecuados
RUN chown -R www-data:www-data /var/www/html && \
    chmod -R 755 /var/www/html

# Exponer puertos
EXPOSE 80
EXPOSE 443

# Health check
HEALTHCHECK --interval=30s --timeout=10s --start-period=5s --retries=3 \
    CMD curl -f http://localhost/ || exit 1

CMD ["/usr/local/bin/start.sh"]