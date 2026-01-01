#!/usr/bin/env bash
# exit on error
set -o errexit

echo "--- 1. Installing PHP Dependencies ---"
composer install --no-dev --optimize-autoloader

echo "--- 2. Building Frontend Assets ---"
npm install
npm run build

echo "--- 3. Clearing Caches ---"
php artisan config:cache
php artisan route:cache
php artisan view:cache

echo "--- 4. Running Database Migrations ---"
php artisan migrate --force