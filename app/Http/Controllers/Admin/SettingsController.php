<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Services\TelegramService;
use Illuminate\Http\Request;

class SettingsController extends Controller
{
    public function index()
    {
        $settings = Setting::allCached();
        $telegramConfigured = !empty(config('services.telegram.bot_token')) && !empty(config('services.telegram.chat_id'));
        return view('admin.settings', compact('settings', 'telegramConfigured'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'store_phone' => 'required|string|max:50',
            'store_address' => 'required|string|max:150',
            'store_email' => 'required|email|max:150',
            'store_instagram' => 'nullable|url|max:255',
            'store_facebook' => 'nullable|url|max:255',
            'store_hours' => 'required|string|max:50',
            'shipping_courier' => 'required|numeric|min:0|max:999',
            'shipping_belpost' => 'required|numeric|min:0|max:999',
            'shipping_europost' => 'required|numeric|min:0|max:999',
            'free_shipping_threshold' => 'required|numeric|min:0|max:99999',
        ]);

        $validated['shipping_courier'] = number_format((float)$validated['shipping_courier'], 2, '.', '');
        $validated['shipping_belpost'] = number_format((float)$validated['shipping_belpost'], 2, '.', '');
        $validated['shipping_europost'] = number_format((float)$validated['shipping_europost'], 2, '.', '');
        $validated['free_shipping_threshold'] = number_format((float)$validated['free_shipping_threshold'], 2, '.', '');

        Setting::setMany($validated);

        return back()->with('success', 'Настройки магазина сохранены.');
    }

    public function testTelegram(TelegramService $telegramService)
    {
        $ok = $telegramService->sendMessage(
            "🔔 <b>Тест уведомлений KADIS</b>\n\nПроверка связи из админ-панели прошла успешно (" . now()->format('d.m.Y H:i:s') . ")."
        );

        if ($ok) {
            return back()->with('success', 'Тестовое сообщение успешно отправлено в Telegram!');
        }

        return back()->withErrors([
            'telegram' => 'Не удалось отправить сообщение в Telegram. Проверьте TELEGRAM_BOT_TOKEN и TELEGRAM_CHAT_ID в файле .env.',
        ]);
    }
}
