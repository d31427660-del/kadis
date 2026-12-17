<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('telegram:test {chat_id}', function () {
    $chatId = $this->argument('chat_id');
    $this->info("Отправка тестового сообщения на ID чата: " . $chatId);

    config(['services.telegram.chat_id' => $chatId]);

    $telegramService = app(\App\Services\TelegramService::class);
    $result = $telegramService->sendMessage("🔔 <b>Проверка связи с KADIS</b>\n\nЭто тестовое сообщение для проверки работы Telegram-бота. Если вы видите это сообщение, значит настройки указаны верно и интеграция работает!");

    if ($result) {
        $this->info("Успешно! Проверьте ваш Telegram.");
    } else {
        $this->error("Ошибка при отправке сообщения. Подробности смотрите в storage/logs/laravel.log.");
    }
})->purpose('Send a test message to a Telegram chat ID');

Artisan::command('kadis:backup-db', function () {
    $dir = storage_path('backups');
    if (!is_dir($dir)) {
        mkdir($dir, 0755, true);
    }

    $connection = config('database.default');
    $timestamp = now()->format('Y-m-d_H-i-s');

    if ($connection === 'sqlite') {
        $source = config('database.connections.sqlite.database');
        if (is_file($source)) {
            $dest = "{$dir}/kadis_sqlite_{$timestamp}.sqlite";
            copy($source, $dest);
            $this->info("SQLite backup saved: {$dest}");
        }
    } elseif (in_array($connection, ['mysql', 'mariadb'], true)) {
        $cfg = config("database.connections.{$connection}");
        $dest = "{$dir}/kadis_db_{$timestamp}.sql.gz";
        $cmd = sprintf(
            'MYSQL_PWD=%s mysqldump -h %s -P %s -u %s --single-transaction %s | gzip > %s',
            escapeshellarg((string)($cfg['password'] ?? '')),
            escapeshellarg((string)($cfg['host'] ?? '127.0.0.1')),
            escapeshellarg((string)($cfg['port'] ?? '3306')),
            escapeshellarg((string)($cfg['username'] ?? '')),
            escapeshellarg((string)($cfg['database'] ?? '')),
            escapeshellarg($dest)
        );
        exec($cmd, $out, $code);
        if ($code === 0) {
            $this->info("MySQL backup saved: {$dest}");
        } else {
            $this->error("MySQL backup failed with exit code {$code}");
        }
    }

    // Keep only the 7 most recent backup files
    $files = glob("{$dir}/kadis_*");
    if ($files && count($files) > 7) {
        usort($files, fn ($a, $b) => filemtime($b) <=> filemtime($a));
        foreach (array_slice($files, 7) as $oldFile) {
            @unlink($oldFile);
        }
    }
})->purpose('Create a rotated database backup in storage/backups');

Schedule::command('auth:clear-resets')->daily();
Schedule::command('kadis:backup-db')->dailyAt('03:00');
