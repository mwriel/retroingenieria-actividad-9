#!/bin/bash
echo "Generando certificados SSL..."
mkdir -p /etc/apache2/ssl

openssl genrsa -out /etc/apache2/ssl/private.key 2048

openssl req -new -x509 \
    -key /etc/apache2/ssl/private.key \
    -out /etc/apache2/ssl/server.crt \
    -days 365 \
    -subj "/C=MX/ST=Jalisco/L=Guadalajara/O=CETI/CN=localhost" \
    -addext "subjectAltName = DNS:localhost, IP:127.0.0.1" \
    -addext "keyUsage = digitalSignature, keyEncipherment" \
    -addext "extendedKeyUsage = serverAuth"

chmod 600 /etc/apache2/ssl/private.key
chmod 644 /etc/apache2/ssl/server.crt
chown www-data:www-data /etc/apache2/ssl/*

echo "✓ Certificados generados con datos de CETI"