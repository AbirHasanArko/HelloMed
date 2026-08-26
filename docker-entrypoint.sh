#!/bin/bash

# Ensure we are in the correct directory
cd /var/www

# Install composer dependencies
echo "Installing composer dependencies..."
composer install --no-interaction --prefer-dist --optimize-autoloader

# Install NPM dependencies and build assets
echo "Building frontend assets..."
npm install
npm run build

# Setup .env if it doesn't exist
if [ ! -f ".env" ]; then
    echo "Creating .env file..."
    cp .env.example .env
    php artisan key:generate
fi

# Wait for MySQL to be ready
echo "Waiting for database connection..."
while ! php artisan db:monitor > /dev/null 2>&1; do
    sleep 2
done

# Run migrations and seed
echo "Running database migrations..."
php artisan migrate --force --seed

# Trigger Mistral model download in the background via Ollama API
echo "Triggering Mistral model download in Ollama (this will happen in the background)..."
curl -s -X POST http://ollama:11434/api/pull -d '{"name": "mistral"}' > /dev/null &

# Start PHP-FPM
echo "Starting PHP-FPM..."
exec php-fpm
