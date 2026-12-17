<?php

namespace App\Services;

use App\Models\Order;
use App\Models\User;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class TelegramService
{
    protected string $botToken;
    protected string $chatId;

    public function __construct()
    {
        $this->botToken = config('services.telegram.bot_token') ?? '';
        $this->chatId = config('services.telegram.chat_id') ?? '';
    }

    /**
     * Send a raw HTML formatted message to Telegram (supports multiple comma-separated chat IDs).
     */
    public function sendMessage(string $text): bool
    {
        if (app()->environment('testing')) {
            return true;
        }

        if (empty($this->botToken) || empty($this->chatId)) {
            Log::warning('Telegram notifications are not configured: bot_token or chat_id is missing.');
            return false;
        }

        // Support multiple chat IDs separated by commas
        $chatIds = array_filter(array_map('trim', explode(',', $this->chatId)));
        
        if (empty($chatIds)) {
            Log::warning('Telegram notifications: No valid chat IDs found in configuration.');
            return false;
        }

        $allSuccessful = true;

        foreach ($chatIds as $id) {
            try {
                $response = Http::timeout(5)
                    ->retry(2, 200)
                    ->post("https://api.telegram.org/bot{$this->botToken}/sendMessage", [
                        'chat_id' => $id,
                        'text' => $text,
                        'parse_mode' => 'HTML',
                        'disable_web_page_preview' => true,
                    ]);

                if (!$response->successful()) {
                    Log::error("Telegram API error response for chat ID {$id}: " . $response->body());
                    $allSuccessful = false;
                }
            } catch (\Exception $e) {
                Log::error("Failed to send Telegram message to chat ID {$id}: " . $e->getMessage());
                $allSuccessful = false;
            }
        }

        return $allSuccessful;
    }

    /**
     * Format and send new order notification to Telegram.
     */
    public function sendOrderNotification(Order $order, array $stockWarnings = []): bool
    {
        $deliveryMethods = [
            'courier' => 'Курьер',
            'pickup' => 'Самовывоз',
            'belpost' => 'Белпочта',
            'europost' => 'Европочта',
        ];

        $delivery = $deliveryMethods[$order->delivery_method] ?? $order->delivery_method;

        // Custom context-aware payment method translation
        $payment = $order->payment_method;
        if ($payment === 'cash') {
            if (in_array($order->delivery_method, ['belpost', 'europost'])) {
                $payment = 'Наложенным платежом';
            } else {
                $payment = 'Наличными при получении';
            }
        } elseif ($payment === 'card') {
            if ($order->delivery_method === 'pickup') {
                $payment = 'Картой при самовывозе';
            } else {
                $payment = 'Картой курьеру';
            }
        } elseif ($payment === 'erip') {
            $payment = 'ЕРИП';
        }

        $itemsText = '';
        foreach ($order->items as $item) {
            $nameFormatted = htmlspecialchars($item->name, ENT_QUOTES, 'UTF-8');
            $nameFormatted = str_replace(' — Кому:', "\n  Кому:", $nameFormatted);
            $nameFormatted = str_replace(' — Пожелание:', "\n  Пожелание:", $nameFormatted);

            $itemsText .= "• " . $nameFormatted . "\n  Кол-во: {$item->qty} шт. x " . number_format($item->price, 2, '.', '') . " BYN\n\n";
        }

        $adminOrderUrl = route('admin.orders.show', $order->order_number);

        $text = "🛍 <b>Новый заказ: " . htmlspecialchars($order->order_number, ENT_QUOTES, 'UTF-8') . "</b>\n\n"
             . "<b>Клиент:</b> " . htmlspecialchars($order->customer_name, ENT_QUOTES, 'UTF-8') . "\n"
             . "<b>Телефон:</b> " . htmlspecialchars($order->customer_phone, ENT_QUOTES, 'UTF-8') . "\n"
             . "<b>Email:</b> " . htmlspecialchars($order->customer_email, ENT_QUOTES, 'UTF-8') . "\n\n"
             . "<b>Способ доставки:</b> " . htmlspecialchars($delivery, ENT_QUOTES, 'UTF-8') . "\n"
             . "<b>Адрес:</b> " . htmlspecialchars($order->city . ', ' . $order->address, ENT_QUOTES, 'UTF-8') . ($order->zip ? " (" . htmlspecialchars($order->zip, ENT_QUOTES, 'UTF-8') . ")" : "") . "\n"
             . "<b>Способ оплаты:</b> " . htmlspecialchars($payment, ENT_QUOTES, 'UTF-8') . "\n";

        if ($order->comment) {
            $text .= "<b>Комментарий:</b> " . htmlspecialchars($order->comment, ENT_QUOTES, 'UTF-8') . "\n";
        }

        $text .= "\n<b>Товары в заказе:</b>\n{$itemsText}\n"
              . "<b>Итого:</b>\n"
              . "Подитог: " . number_format($order->subtotal, 2, '.', '') . " BYN\n"
              . "Доставка: " . number_format($order->shipping, 2, '.', '') . " BYN\n";

        if ($order->discount > 0) {
            $text .= "Скидка: " . number_format($order->discount, 2, '.', '') . " BYN\n";
        }

        if ($order->points_spent > 0) {
            $text .= "Оплата бонусами: " . number_format($order->points_spent, 2, '.', '') . " BYN\n";
        }

        $text .= "<b>К оплате: " . number_format($order->total, 2, '.', '') . " BYN</b>\n";

        if (!empty($stockWarnings)) {
            $text .= "\n<b>ВНИМАНИЕ (Склад):</b>\n";
            foreach ($stockWarnings as $warning) {
                if (str_contains($warning, 'последний') || str_contains($warning, 'закончился')) {
                    $text .= "❌ " . htmlspecialchars($warning, ENT_QUOTES, 'UTF-8') . "\n";
                } else {
                    $text .= "⚠️ " . htmlspecialchars($warning, ENT_QUOTES, 'UTF-8') . "\n";
                }
            }
        }

        $text .= "\nСсылка: <a href=\"{$adminOrderUrl}\">Просмотреть заказ в админ-панели</a>";

        return $this->sendMessage($text);
    }

    /**
     * Format and send new user registration notification to Telegram.
     */
    public function sendUserRegistrationNotification(User $user, string $method = 'Email'): bool
    {
        $adminUserUrl = route('admin.users.index', ['search' => $user->email]);

        $text = "👤 <b>Новый пользователь зарегистрирован!</b>\n\n"
             . "<b>ID:</b> {$user->id}\n"
             . "<b>Имя:</b> " . htmlspecialchars($user->name, ENT_QUOTES, 'UTF-8') . "\n"
             . "<b>Email:</b> " . htmlspecialchars($user->email, ENT_QUOTES, 'UTF-8') . "\n"
             . "<b>Телефон:</b> " . htmlspecialchars($user->phone ?? 'Не указан', ENT_QUOTES, 'UTF-8') . "\n"
             . "<b>Способ регистрации:</b> " . htmlspecialchars($method, ENT_QUOTES, 'UTF-8') . "\n\n"
             . "Ссылка: <a href=\"{$adminUserUrl}\">Найти пользователя в админ-панели</a>";

        return $this->sendMessage($text);
    }
}
