#!/bin/bash
# ==============================================================================
# KADIS Beauty — hoster.by Git Terminal Deployment Script
# Usage: ./deploy.sh
# ==============================================================================

set -e

# Detect PHP 8.3+ binary (CloudLinux / hoster.by alt-php or standard php)
if [ -x "/opt/alt/php84/usr/bin/php" ]; then
    PHP_BIN="/opt/alt/php84/usr/bin/php"
elif [ -x "/opt/alt/php83/usr/bin/php" ]; then
    PHP_BIN="/opt/alt/php83/usr/bin/php"
else
    PHP_BIN="php"
fi

echo "🚀 Деплой KADIS Beauty на hoster.by (PHP: $($PHP_BIN -r 'echo PHP_VERSION;'))..."

if [ ! -f .env ]; then
    echo "❌ Ошибка: файл .env не найден! Скопируйте .env.production.example в .env и настройте подключение."
    exit 1
fi

echo "🔒 Включаем режим обслуживания..."
$PHP_BIN artisan down --retry=60 || true
trap '$PHP_BIN artisan up >/dev/null 2>&1 || true' EXIT

if [ -d .git ]; then
    echo "📥 Получаем обновления из Git..."
    git pull origin main
fi

if command -v composer &> /dev/null; then
    echo "📦 Обновляем зависимости Composer..."
    $PHP_BIN "$(command -v composer)" install --no-dev --prefer-dist --optimize-autoloader --no-interaction
fi

echo "🗄️ Применяем миграции базы данных..."
$PHP_BIN artisan migrate --force

echo "⚡️ Обновляем production-кэши..."
$PHP_BIN artisan optimize:clear
$PHP_BIN artisan config:cache
$PHP_BIN artisan route:cache
$PHP_BIN artisan view:cache
$PHP_BIN artisan event:cache

echo "🔗 Проверяем символическую ссылку storage..."
$PHP_BIN artisan storage:link --quiet || true

echo "🔑 Проверяем права доступа..."
chmod -R 775 storage bootstrap/cache || true

echo "🔓 Возвращаем сайт в работу..."
$PHP_BIN artisan up

echo "✅ Деплой на hoster.by успешно завершён!"
