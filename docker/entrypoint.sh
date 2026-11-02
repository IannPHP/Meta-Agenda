#!/bin/sh
set -e
cd /var/www/html

# 1) .env: cria a partir do exemplo e gera uma APP_KEY nova (a do .env.example é pública)
if [ ! -f .env ]; then
    echo ">> Criando .env a partir do .env.example"
    cp .env.example .env
    NEW_ENV=1
fi

# 2) Dependências PHP
if [ ! -d vendor ]; then
    echo ">> Instalando dependências (composer install)"
    composer install --no-interaction --prefer-dist
fi

if [ "$NEW_ENV" = "1" ]; then
    php artisan key:generate --force
fi

# 3) Pastas gravaveis
mkdir -p storage/framework/cache storage/framework/sessions storage/framework/views storage/logs bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache 2>/dev/null || true
chmod -R ug+rwX storage bootstrap/cache 2>/dev/null || true

# 4) Banco
if [ "$AUTO_MIGRATE" = "true" ]; then
    echo ">> Rodando migrations"
    php artisan migrate --force
    if [ "$AUTO_SEED" = "true" ] && [ ! -f storage/app/.seeded ]; then
        echo ">> Rodando seeders (primeira vez)"
        php artisan db:seed --force
        touch storage/app/.seeded
    fi
fi

php artisan storage:link 2>/dev/null || true
php artisan config:clear >/dev/null 2>&1 || true

exec "$@"
