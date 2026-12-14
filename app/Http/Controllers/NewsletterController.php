<?php

namespace App\Http\Controllers;

use App\Models\NewsletterSubscriber;
use Illuminate\Http\Request;

class NewsletterController extends Controller
{
    public function subscribe(Request $request)
    {
        $request->validate([
            'email' => 'required|email|max:150',
            'source' => 'nullable|in:popup,footer,quiz',
        ], [
            'email.required' => 'Введите email',
            'email.email' => 'Некорректный email',
        ]);

        $email = $request->email;
        $source = $request->input('source', 'footer');

        $subscriber = NewsletterSubscriber::where('email', $email)->first();

        if ($subscriber) {
            if (!$subscriber->promo_sent) {
                $subscriber->update(['promo_sent' => true]);
                return response()->json([
                    'success' => true,
                    'message' => 'Промокод NEWCLIENT10 отправлен на ваш email!',
                    'promo_code' => 'NEWCLIENT10',
                ]);
            }
            return response()->json(['success' => true, 'message' => 'Вы уже подписаны на нашу рассылку!']);
        }

        NewsletterSubscriber::create([
            'email' => $email,
            'promo_sent' => true,
            'source' => $source,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Промокод NEWCLIENT10 отправлен на ваш email! Скидка 10% на первый заказ.',
            'promo_code' => 'NEWCLIENT10',
        ]);
    }
}
