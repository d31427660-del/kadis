<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('telegram:test {chat_id}', function () {
    $chatId = $this->argument('chat_id');
    $this->info("Отправка тестового сообщения на ID чата: " . $chatId);
    
    // Temporarily configure chat ID for the test run
    config(['services.telegram.chat_id' => $chatId]);
    
    $telegramService = app(\App\Services\TelegramService::class);
    $result = $telegramService->sendMessage("🔔 <b>Проверка связи с KADIS</b>\n\nЭто тестовое сообщение для проверки работы Telegram-бота. Если вы видите это сообщение, значит настройки указаны верно и интеграция работает!");
    
    if ($result) {
        $this->info("Успешно! Проверьте ваш Telegram.");
    } else {
        $this->error("Ошибка при отправке сообщения. Подробности смотрите в storage/logs/laravel.log.");
    }
})->purpose('Send a test message to a Telegram chat ID');
