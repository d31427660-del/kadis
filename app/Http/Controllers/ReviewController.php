<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    public function list(Request $request)
    {
        $productId = (int)$request->query('product_id');
        if (!$productId) {
            return response()->json(['error' => 'product_id required'], 400);
        }

        $reviews = Review::where('product_id', $productId)
            ->where('is_approved', true)
            ->orderBy('created_at', 'desc')
            ->limit(20)
            ->get(['author_name', 'author_city', 'rating', 'text', 'created_at']);

        $average = Review::where('product_id', $productId)
            ->where('is_approved', true)
            ->avg('rating');

        $average = round((float)$average, 1);

        return response()->json([
            'success' => true,
            'reviews' => $reviews,
            'average' => $average,
            'count' => $reviews->count()
        ]);
    }

    public function add(Request $request)
    {
        $request->validate([
            'product_id' => 'required|integer',
            'author_name' => 'required|string|max:100',
            'author_city' => 'nullable|string|max:100',
            'rating' => 'required|integer|min:1|max:5',
            'text' => 'required|string|min:10',
        ], [
            'product_id.required' => 'Укажите товар',
            'author_name.required' => 'Введите ваше имя',
            'text.required' => 'Напишите отзыв',
            'text.min' => 'Отзыв слишком короткий (минимум 10 символов)',
        ]);

        $product = Product::where('id', $request->product_id)
            ->where('is_active', true)
            ->first();

        if (!$product) {
            return response()->json(['error' => 'Товар не найден'], 404);
        }

        Review::create([
            'product_id' => $request->product_id,
            'user_id' => Auth::id(),
            'author_name' => $request->author_name,
            'author_city' => $request->author_city,
            'rating' => $request->rating,
            'text' => $request->text,
            'is_approved' => false, // Needs moderation
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Спасибо за отзыв! Он появится после проверки модератором.',
        ]);
    }

    public function products(Request $request)
    {
        $search = trim((string)$request->query('search', ''));
        $query = Product::where('is_active', true)->where('price', '>', 0);

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('brand', 'like', "%{$search}%");
            });
        }

        $products = $query->orderBy('name')
            ->limit(40)
            ->get(['id', 'name', 'brand']);

        return response()->json([
            'success' => true,
            'products' => $products
        ]);
    }
}
