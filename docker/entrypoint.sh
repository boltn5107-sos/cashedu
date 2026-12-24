#!/bin/bash

echo "==> CashEdu startup..."

# Lien storage (non-bloquant)
php artisan storage:link --force 2>/dev/null || true

# Cache production (non-bloquant)
php artisan config:cache || echo "[WARN] config:cache failed"
php artisan route:cache || echo "[WARN] route:cache failed"
php artisan view:cache  || echo "[WARN] view:cache failed"

# Migrations (non-bloquant — la DB peut ne pas etre encore prete)
php artisan migrate --force 2>&1 || echo "[WARN] migrate failed — l'appli demarre quand meme"

# Comptes de test (idempotent via firstOrCreate)
php artisan db:seed --class=TestSeeder --force 2>&1 || echo "[WARN] seed failed"

echo "==> Démarrage Apache..."
exec apache2-foreground
