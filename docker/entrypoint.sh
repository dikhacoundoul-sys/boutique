
#!/bin/sh

set -e

echo "Préparation de la base de données Dija Beauty..."

php artisan config:clear

php artisan migrate --force

echo "Démarrage de Dija Beauty..."

exec /usr/bin/supervisord -n
