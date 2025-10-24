#!/bin/bash

set -e  # Salir en error

echo "Iniciando configuración de Apache SSL..."

# Verificar y generar certificados si no existen
if [ ! -f /etc/apache2/ssl/server.crt ] || [ ! -f /etc/apache2/ssl/private.key ]; then
    echo "Generando certificados SSL auto-firmados..."
    /usr/local/bin/generate-certs.sh
else
    echo "✓ Certificados SSL ya existen"
fi

# Verificar configuración de Apache
echo "Verificando configuración de Apache..."
apache2ctl configtest

echo "✓ Configuración OK. Iniciando Apache..."
exec apache2ctl -D FOREGROUND