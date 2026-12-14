<?php
/**
 * KADIS Beauty — ISPmanager One-Click Web Installer & Optimizer
 * 
 * Использование:
 * Откройте в браузере: https://kadis.by/ispmanager_setup.php?key=kadis2026
 * После выполнения скрипт выдаст отчет и предложит удалить себя в целях безопасности.
 */

// Секретный ключ безопасности (защита от случайного запуска посторонними)
$secretKey = 'kadis2026';

if (!isset($_GET['key']) || $_GET['key'] !== $secretKey) {
    header('HTTP/1.1 403 Forbidden');
    die('<h2 style="color:red; font-family:sans-serif; text-align:center; margin-top:50px;">403 Доступ запрещен. Укажите правильный секретный ключ: ?key=kadis2026</h2>');
}

// Переходим в корень Laravel (на уровень выше public/)
$baseDir = dirname(__DIR__);
chdir($baseDir);

$output = [];
$status = 'success';

$output[] = "==========================================================";
$output[] = "   KADIS Beauty — Инициализация проекта на ISPmanager     ";
$output[] = "==========================================================";
$output[] = "Рабочая папка проекта: " . $baseDir;
$output[] = "Версия PHP: " . PHP_VERSION;

// 1. Проверка .env
if (file_exists($baseDir . '/.env')) {
    $output[] = "✓ Файл .env найден.";
} elseif (file_exists($baseDir . '/.env.production.example')) {
    copy($baseDir . '/.env.production.example', $baseDir . '/.env');
    $output[] = "! Файл .env создан из .env.production.example. Обязательно отредактируйте параметры БД в ISPmanager!";
} else {
    $output[] = "✗ Ошибка: файл .env не найден!";
    $status = 'error';
}

// 2. Создание символической ссылки storage -> storage/app/public
$target = $baseDir . '/storage/app/public';
$link = $baseDir . '/public/storage';

if (is_link($link)) {
    $currentTarget = @readlink($link);
    if (!file_exists($link) || ($currentTarget !== false && $currentTarget !== $target && $currentTarget !== '../storage/app/public')) {
        @unlink($link);
        if (@symlink($target, $link)) {
            $output[] = "✓ Некорректная ссылка public/storage заменена и теперь указывает на целевую папку.";
        } else {
            $output[] = "! Некорректная ссылка public/storage удалена, но создать новую через PHP не удалось. Выполните: php artisan storage:link";
        }
    } else {
        $output[] = "✓ Символическая ссылка public/storage уже существует и валидна.";
    }
} else {
    if (file_exists($link)) {
        $output[] = "! Папка public/storage существует, но не является ссылкой.";
    } else {
        if (@symlink($target, $link)) {
            $output[] = "✓ Символическая ссылка public/storage успешно создана!";
        } else {
            $output[] = "! Не удалось создать symlink через PHP (возможно, ограничено хостингом). Создайте ссылку через консоль: php artisan storage:link";
        }
    }
}

// 3. Проверка прав на запись в storage и bootstrap/cache
$writableDirs = [
    $baseDir . '/storage',
    $baseDir . '/storage/framework',
    $baseDir . '/storage/framework/cache',
    $baseDir . '/storage/framework/sessions',
    $baseDir . '/storage/framework/views',
    $baseDir . '/storage/logs',
    $baseDir . '/bootstrap/cache',
];

foreach ($writableDirs as $dir) {
    if (!is_dir($dir)) {
        @mkdir($dir, 0775, true);
    }
    if (is_writable($dir)) {
        $output[] = "✓ Папка доступна для записи: " . str_replace($baseDir, '', $dir);
    } else {
        @chmod($dir, 0775);
        if (is_writable($dir)) {
            $output[] = "✓ Права исправлены (0775): " . str_replace($baseDir, '', $dir);
        } else {
            $output[] = "✗ ВНИМАНИЕ: Нет прав на запись: " . str_replace($baseDir, '', $dir) . " (нужен chmod 775)";
            $status = 'warning';
        }
    }
}

// 4. Оптимизация и кэширование Laravel
try {
    require $baseDir . '/vendor/autoload.php';
    $app = require_once $baseDir . '/bootstrap/app.php';
    $kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
    $kernel->bootstrap();

    // Проверка соединения с базой данных
    try {
        Illuminate\Support\Facades\DB::connection()->getPdo();
        $output[] = "✓ Соединение с базой данных MySQL: УСПЕШНО ПОДКЛЮЧЕНО!";
    } catch (\Throwable $dbErr) {
        $output[] = "✗ Ошибка подключения к базе данных: " . $dbErr->getMessage();
        $output[] = "  -> Проверьте DB_DATABASE, DB_USERNAME, DB_PASSWORD в файле .env через ISPmanager.";
        $status = 'warning';
    }

    // Запуск команд оптимизации
    Illuminate\Support\Facades\Artisan::call('config:cache');
    $output[] = "✓ Конфигурация закэширована (config:cache)";

    Illuminate\Support\Facades\Artisan::call('route:cache');
    $output[] = "✓ Маршруты закэшированы (route:cache)";

    Illuminate\Support\Facades\Artisan::call('view:cache');
    $output[] = "✓ Blade-шаблоны скомпилированы (view:cache)";

} catch (\Throwable $e) {
    $output[] = "! Ошибка при оптимизации Artisan: " . $e->getMessage();
}

$output[] = "==========================================================";
$output[] = $status === 'success' ? "🎉 НАСТРОЙКА УСПЕШНО ЗАВЕРШЕНА!" : "⚠️ Настройка завершена с предупреждениями (см. лог выше).";
$output[] = "==========================================================";

// Удаление скрипта по кнопке
if (isset($_POST['delete_self'])) {
    @unlink(__FILE__);
    echo "<h2 style='color:green; font-family:sans-serif;'>Скрипт ispmanager_setup.php успешно удален с сервера!</h2>";
    echo "<p><a href='/'>Перейти на главную страницу магазина →</a></p>";
    exit;
}

?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>KADIS Beauty — Отчет об установке на ISPmanager</title>
    <style>
        body { font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif; background: #f8f7f4; color: #16171b; padding: 40px 20px; }
        .card { max-width: 780px; margin: 0 auto; background: #fff; border-radius: 8px; box-shadow: 0 10px 30px rgba(0,0,0,0.06); padding: 32px; border: 1px solid #eae7e1; }
        h1 { margin-top: 0; font-size: 20px; color: #9a7d4a; }
        pre { background: #16171b; color: #2ecc71; padding: 20px; border-radius: 6px; font-size: 13px; line-height: 1.5; overflow-x: auto; white-space: pre-wrap; }
        .btn-delete { background: #e74c3c; color: #fff; border: none; padding: 12px 24px; font-size: 14px; font-weight: 600; border-radius: 4px; cursor: pointer; }
        .btn-home { background: #16171b; color: #fff; text-decoration: none; padding: 12px 24px; font-size: 14px; font-weight: 600; border-radius: 4px; display: inline-block; margin-right: 12px; }
    </style>
</head>
<body>
    <div class="card">
        <h1>📦 KADIS Beauty — Отчет инициализации на ISPmanager</h1>
        <pre><?= htmlspecialchars(implode("\n", $output)) ?></pre>
        <div style="margin-top: 24px; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 16px;">
            <a href="/" class="btn-home">Открыть сайт магазина →</a>
            <form method="POST" onsubmit="return confirm('Удалить этот установочный скрипт с сервера?');">
                <button type="submit" name="delete_self" value="1" class="btn-delete">🗑️ Удалить этот скрипт (Безопасность)</button>
            </form>
        </div>
    </div>
</body>
</html>
