#!/bin/bash
set -e

echo "==> CashEdu startup..."

# Lien storage
php artisan storage:link --force 2>/dev/null || true

# Cache production
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Migrations automatiques
php artisan migrate --force

echo "==> Démarrage Apache..."
exec apache2-foreground
