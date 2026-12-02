#!/bin/bash
set -e

cd /var/www/html

if [ -f "artisan" ]; then
    mkdir -p storage/framework/{sessions,views,cache} storage/logs bootstrap/cache
    chmod -R 775 storage bootstrap/cache || true

    if [ ! -f ".env" ] && [ -f ".env.example" ]; then
        cp .env.example .env
    fi

    # Instalar dependencias PHP en el volumen rápido si aún no existen o cambió composer.lock
    LOCK_HASH=""
    if [ -f "composer.lock" ]; then
        LOCK_HASH=$(sha256sum composer.lock | awk '{print $1}')
    fi

    if [ ! -f "vendor/autoload.php" ] || [ ! -f "vendor/.composer.lock.sha256" ] || [ "$(cat vendor/.composer.lock.sha256 2>/dev/null)" != "$LOCK_HASH" ]; then
        echo "Sincronizando vendor en volumen Docker..."
        composer install --no-interaction --prefer-dist --optimize-autoloader
        if [ -n "$LOCK_HASH" ]; then
            echo "$LOCK_HASH" > vendor/.composer.lock.sha256
        fi
    fi

    # Cargar variables de DB desde .env para esperar a MySQL
    if [ -f ".env" ]; then
        DB_HOST_VAL=$(grep -E '^DB_HOST=' .env | cut -d '=' -f2- | tr -d '"' | tr -d "'" | tr -d '\r')
        DB_PORT_VAL=$(grep -E '^DB_PORT=' .env | cut -d '=' -f2- | tr -d '"' | tr -d "'" | tr -d '\r')
        DB_USER_VAL=$(grep -E '^DB_USERNAME=' .env | cut -d '=' -f2- | tr -d '"' | tr -d "'" | tr -d '\r')
        DB_PASS_VAL=$(grep -E '^DB_PASSWORD=' .env | cut -d '=' -f2- | tr -d '"' | tr -d "'" | tr -d '\r')
    fi

    DB_HOST_VAL=${DB_HOST_VAL:-$DB_HOST}
    DB_PORT_VAL=${DB_PORT_VAL:-${DB_PORT:-3306}}
    DB_USER_VAL=${DB_USER_VAL:-$DB_USERNAME}
    DB_PASS_VAL=${DB_PASS_VAL:-$DB_PASSWORD}

    if [ "$DB_HOST_VAL" = "mysql" ] || [ -n "$DB_HOST_VAL" ]; then
        echo "Esperando conexión con MySQL ($DB_HOST_VAL:$DB_PORT_VAL)..."
        for i in $(seq 1 30); do
            if php -r "try { new PDO('mysql:host=' . \$argv[1] . ';port=' . \$argv[2], \$argv[3], \$argv[4]); exit(0); } catch (Exception \$e) { exit(1); }" "$DB_HOST_VAL" "$DB_PORT_VAL" "$DB_USER_VAL" "$DB_PASS_VAL" 2>/dev/null; then
                echo "MySQL disponible."
                break
            fi
            sleep 2
        done
    fi

    if [ -f "vendor/autoload.php" ]; then
        if grep -q "^APP_KEY=$" .env 2>/dev/null; then
            php artisan key:generate --force || true
        fi
        php artisan storage:link 2>/dev/null || true
        php artisan filament:assets 2>/dev/null || true
        php artisan icons:cache 2>/dev/null || true
        php artisan filament:cache-components 2>/dev/null || true
    fi
fi

exec "$@"
