#!/bin/bash
set -e

# Si no existe .env, créalo desde .env.example (aunque Render usa variables de entorno)
if [ ! -f /var/www/html/.env ]; then
    cp /var/www/html/.env.example /var/www/html/.env
fi

# Genera la clave de la aplicación si no está definida en las variables de entorno
if [ -z "$APP_KEY" ]; then
    php artisan key:generate --force
fi

# Limpia y cachea la configuración para producción
php artisan optimize:clear
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Ejecuta las migraciones (necesario para crear las tablas en la BD de Render)
php artisan migrate --force

# Inicia Apache
exec apache2-foreground