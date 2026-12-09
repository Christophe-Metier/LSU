#!/usr/bin/env bash
# Installation complète d'un VPS Hostinger (Ubuntu 22.04 / 24.04) pour le projet Laravel LSU.
# A lancer en root :  sudo bash setup-vps.sh mon-domaine.fr
set -euo pipefail

DOMAIN="${1:-_}"                                   # ton nom de domaine, ou "_" pour l'IP seule
REPO="https://github.com/Christophe-Metier/LSU.git"
APP_DIR="/var/www/LSU"
PHP_VERSION="8.4"

if [ "$(id -u)" -ne 0 ]; then
  echo "Lance ce script en root : sudo bash $0 $DOMAIN"; exit 1
fi

export DEBIAN_FRONTEND=noninteractive

echo "==> Mise à jour du système"
apt-get update -y
apt-get upgrade -y
apt-get install -y software-properties-common ca-certificates curl git unzip ufw sqlite3

echo "==> PHP $PHP_VERSION + extensions Laravel"
add-apt-repository -y ppa:ondrej/php
apt-get update -y
apt-get install -y \
  php${PHP_VERSION}-fpm php${PHP_VERSION}-cli php${PHP_VERSION}-common \
  php${PHP_VERSION}-mbstring php${PHP_VERSION}-xml php${PHP_VERSION}-curl \
  php${PHP_VERSION}-zip php${PHP_VERSION}-bcmath php${PHP_VERSION}-intl \
  php${PHP_VERSION}-sqlite3 php${PHP_VERSION}-mysql php${PHP_VERSION}-gd \
  php${PHP_VERSION}-opcache

echo "==> Composer"
if ! command -v composer >/dev/null; then
  curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer
fi

echo "==> Node.js 22 (pour Vite si besoin)"
if ! command -v node >/dev/null; then
  curl -fsSL https://deb.nodesource.com/setup_22.x | bash -
  apt-get install -y nodejs
fi

echo "==> Nginx + Certbot"
apt-get install -y nginx certbot python3-certbot-nginx

echo "==> Pare-feu"
ufw allow OpenSSH
ufw allow 'Nginx Full'
ufw --force enable

echo "==> Récupération du projet"
if [ -d "$APP_DIR/.git" ]; then
  git -C "$APP_DIR" pull
else
  git clone "$REPO" "$APP_DIR"
fi
cd "$APP_DIR"

echo "==> Dépendances PHP"
COMPOSER_ALLOW_SUPERUSER=1 composer install --no-dev --optimize-autoloader --no-interaction

echo "==> Configuration Laravel"
if [ ! -f .env ]; then
  cp .env.example .env
  sed -i "s|^APP_ENV=.*|APP_ENV=production|" .env
  sed -i "s|^APP_DEBUG=.*|APP_DEBUG=false|" .env
  if [ "$DOMAIN" != "_" ]; then
    sed -i "s|^APP_URL=.*|APP_URL=https://$DOMAIN|" .env
  fi
  php artisan key:generate --force
fi
touch database/database.sqlite
php artisan migrate --force

echo "==> Droits des dossiers"
chown -R www-data:www-data storage bootstrap/cache database
chmod -R 775 storage bootstrap/cache database

php artisan config:cache
php artisan route:cache
php artisan view:cache

echo "==> Site Nginx"
cat > /etc/nginx/sites-available/lsu <<NGINX
server {
    listen 80;
    server_name $DOMAIN;
    root $APP_DIR/public;
    index index.php;
    charset utf-8;

    add_header X-Frame-Options "SAMEORIGIN";
    add_header X-Content-Type-Options "nosniff";

    location / {
        try_files \$uri \$uri/ /index.php?\$query_string;
    }

    location = /favicon.ico { access_log off; log_not_found off; }
    location = /robots.txt  { access_log off; log_not_found off; }

    error_page 404 /index.php;

    location ~ ^/index\.php(/|$) {
        fastcgi_pass unix:/run/php/php${PHP_VERSION}-fpm.sock;
        fastcgi_param SCRIPT_FILENAME \$realpath_root\$fastcgi_script_name;
        include fastcgi_params;
        fastcgi_hide_header X-Powered-By;
    }

    location ~ /\.(?!well-known).* { deny all; }
}
NGINX
ln -sf /etc/nginx/sites-available/lsu /etc/nginx/sites-enabled/lsu
rm -f /etc/nginx/sites-enabled/default
nginx -t
systemctl reload nginx
systemctl enable --now php${PHP_VERSION}-fpm nginx

echo
echo "Installation terminée."
if [ "$DOMAIN" != "_" ]; then
  echo "Pour le HTTPS (une fois le domaine pointé vers ce VPS) :"
  echo "  certbot --nginx -d $DOMAIN"
else
  echo "Le site est accessible via l'IP du VPS (http://IP)."
fi
