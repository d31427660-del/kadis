#!/bin/bash
# ==============================================================================
# KADIS Beauty — Production Zero-Downtime Deployment Script
# Usage: ./deploy.sh
# ==============================================================================

set -e

echo "🚀 Начинаем деплой KADIS Beauty..."

# 1. Проверяем наличие .env
if [ ! -f .env ]; then
    echo "❌ Ошибка: файл .env не найден! Скопируйте .env.production.example в .env и настройте подключение."
    exit 1
fi

# 2. Включаем режим обслуживания (с секретным ключом для проверки администратором)
echo "🔒 Включаем режим обслуживания..."
php artisan down --retry=60 || true

# 3. Подтягиваем свежий код из Git (если проект развернут через Git)
if [ -d .git ]; then
    echo "📥 Получаем обновления из Git..."
    git pull origin main || git pull origin master
fi

# 4. Устанавливаем оптимизированные зависимости Composer (без dev-пакетов)
echo "📦 Устанавливаем зависимости Composer..."
composer install --no-dev --prefer-dist --optimize-autoloader --no-interaction

# 5. Применяем миграции базы данных
echo "🗄️ Выполняем миграции базы данных..."
php artisan migrate --force

# 6. Очищаем старые кэши и создаем оптимизированные production-кэши
echo "⚡️ Оптимизируем конфигурации и маршруты..."
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan event:cache

# 7. Проверяем символическую ссылку на storage
echo "🔗 Проверяем символическую ссылку на хранилище медиафайлов..."
php artisan storage:link --quiet || true

# 8. Настраиваем права доступа к папкам кэша и логов
echo "🔑 Настраиваем права доступа к storage и bootstrap/cache..."
chmod -R 775 storage bootstrap/cache || true

# 9. Отключаем режим обслуживания
echo "🔓 Запускаем сайт в работу..."
php artisan up

# 10. Перезапуск очередей или php-fpm (при необходимости)
if command -v systemctl &> /dev/null; then
    sudo systemctl reload php8.2-fpm || sudo systemctl reload php8.3-fpm || true
fi

echo "✅ Деплой KADIS Beauty успешно завершен!"
