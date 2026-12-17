<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Wishlist;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WishlistController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        if (!$user) {
            return response()->json(['error' => 'Необходима авторизация'], 401);
        }

        $wishlistItems = Wishlist::where('user_id', $user->id)
            ->with('product.category')
            ->get();

        $products = $wishlistItems->map(function ($item) {
            return $item->product;
        })->filter(fn ($p) => $p && $p->is_active && $p->stock > 0);

        return response()->json([
            'success' => true,
            'products' => array_values($products->toArray())
        ]);
    }

    public function toggle(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
        ]);

        $user = Auth::user();
        if (!$user) {
            return response()->json(['error' => 'Необходима авторизация'], 401);
        }

        $productId = (int)$request->product_id;
        $exists = Wishlist::where('user_id', $user->id)
            ->where('product_id', $productId)
            ->first();

        if ($exists) {
            $exists->delete();
            $inWishlist = false;
            $message = 'Товар удален из избранного';
        } else {
            Wishlist::create([
                'user_id' => $user->id,
                'product_id' => $productId,
            ]);
            $inWishlist = true;
            $message = 'Товар добавлен в избранное';
        }

        $count = Wishlist::where('user_id', $user->id)->count();

        return response()->json([
            'success' => true,
            'in_wishlist' => $inWishlist,
            'count' => $count,
            'message' => $message
        ]);
    }

    public function ids()
    {
        $user = Auth::user();
        if (!$user) {
            return response()->json(['success' => true, 'ids' => []]);
        }

        $ids = Wishlist::where('user_id', $user->id)->pluck('product_id');

        return response()->json([
            'success' => true,
            'ids' => $ids
        ]);
    }
}
