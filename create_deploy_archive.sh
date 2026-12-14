#!/bin/bash
# ==============================================================================
# KADIS Beauty — Create Ready-to-Upload Production ZIP Archive
# Usage: ./create_deploy_archive.sh
# ==============================================================================

set -e

ARCHIVE_NAME="kadis_production_$(date +%Y%m%d_%H%M%S).zip"

echo "📦 Сборка готового архива для выгрузки на хостинг/сервер..."

# 1. Компиляция фронтенда
echo "🎨 Сборка фронтенда (Vite)..."
npm run build

# 2. Очистка временных кэшей сборки и гарантия структуры каталогов storage
echo "🧹 Очистка временных кэшей..."
rm -f bootstrap/cache/*.php
rm -f storage/framework/views/*.php
mkdir -p storage/framework/{views,cache,sessions} storage/logs bootstrap/cache
touch storage/framework/views/.keep
touch storage/framework/cache/.keep
touch storage/framework/sessions/.keep
touch storage/logs/.keep

# 3. Оптимизация автозагрузчика Composer
echo "⚙️ Оптимизация Composer autoload..."
composer dump-autoload --optimize

# 4. Архивирование проекта
echo "🗜️ Создание архива ${ARCHIVE_NAME}..."
zip -q -r "${ARCHIVE_NAME}" . \
  -x "*.git*" \
  -x "*node_modules*" \
  -x "*.phpunit*" \
  -x "*tests*" \
  -x "*.DS_Store" \
  -x "*.log" \
  -x "*storage/logs/*.log" \
  -x "*storage/framework/views/*.php" \
  -x "*.env" \
  -x "*.env.backup" \
  -x "*.zip" \
  -x "*.sql" \
  -x "*database/*.sql" \
  -x "*database/database.sqlite*" \
  -x "*legacy*" \
  -x "*.vscode*" \
  -x "*public/storage*" \
  -x "*public/symlink.php*" \
  -x "*public/fonts-manifest.dev.json*" \
  -x "*.phpunit.result.cache"

echo ""
echo "=========================================================="
echo "✅ ГОТОВО! Архив для хостинга создан: ${ARCHIVE_NAME}"
echo "📁 Размер: $(ls -lh "${ARCHIVE_NAME}" | awk '{print $5}')"
echo "=========================================================="
echo "ℹ️ Вы можете загрузить этот ZIP на любой хостинг и распаковать в корень сайта."
