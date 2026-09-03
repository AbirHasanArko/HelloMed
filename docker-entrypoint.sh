#!/bin/bash
set -e

# Ensure we are in the correct directory
cd /var/www

# ── Install PHP dependencies ──────────────────────────────────
echo "Installing composer dependencies..."
composer install --no-interaction --prefer-dist --optimize-autoloader

# ── Install NPM dependencies and build assets ────────────────
echo "Building frontend assets..."
npm install
npm run build

# ── Setup .env if it doesn't exist ────────────────────────────
if [ ! -f ".env" ]; then
    echo "Creating .env file..."
    cp .env.example .env

    # Override values for Docker networking
    sed -i 's|DB_HOST=127.0.0.1|DB_HOST=db|g' .env
    sed -i 's|DB_USERNAME=root|DB_USERNAME=hellomed|g' .env
    sed -i 's|DB_PASSWORD=$|DB_PASSWORD=password|g' .env
    sed -i 's|OLLAMA_HOST=http://localhost:11434|OLLAMA_HOST=http://ollama:11434|g' .env

    php artisan key:generate
fi

# ── Wait for MySQL to be ready ────────────────────────────────
echo "Waiting for database connection..."
MAX_RETRIES=40
RETRY=0
until php -r "new PDO('mysql:host=db;port=3306;dbname=hellomed', 'root', 'password', [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);" > /dev/null 2>&1; do
    RETRY=$((RETRY + 1))
    if [ $RETRY -ge $MAX_RETRIES ]; then
        echo "ERROR: Could not connect to database after $MAX_RETRIES attempts."
        exit 1
    fi
    echo "  Database not ready yet... retrying ($RETRY/$MAX_RETRIES)"
    sleep 3
done
echo "Database is ready!"

# ── Run migrations (seed only on first run) ───────────────────
echo "Running database migrations..."
if [ ! -f "/var/www/storage/.seeded" ]; then
    php artisan migrate --force --seed
    touch /var/www/storage/.seeded
    echo "Database seeded for the first time."
else
    php artisan migrate --force
    echo "Migrations applied (skipping seed — already done)."
fi

# ── Link storage for uploads ─────────────────────────────────
php artisan storage:link 2>/dev/null || true

# ── Trigger Mistral model download in Ollama (background) ────
echo "Triggering Mistral model download in Ollama..."
curl -s -X POST http://ollama:11434/api/pull -d '{"name": "mistral"}' > /dev/null 2>&1 &

# ── Fix permissions for PHP-FPM workers ────────────────────────
echo "Fixing permissions for storage and bootstrap/cache..."
chown -R www-data:www-data /var/www/storage /var/www/bootstrap/cache
chmod -R 775 /var/www/storage /var/www/bootstrap/cache

# ── Start PHP-FPM ────────────────────────────────────────────
echo "============================================"
echo "  HelloMed is ready at http://localhost:8000"
echo "============================================"
exec php-fpm
