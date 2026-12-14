<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search');
        $status = $request->query('status');
        $rating = $request->query('rating');

        $query = Review::with('product');

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('author_name', 'like', "%{$search}%")
                  ->orWhere('text', 'like', "%{$search}%")
                  ->orWhereHas('product', fn ($pq) => $pq->where('name', 'like', "%{$search}%"));
            });
        }

        if ($status === 'approved') {
            $query->where('is_approved', true);
        } elseif ($status === 'pending') {
            $query->where('is_approved', false);
        }

        if ($rating) {
            $query->where('rating', (int)$rating);
        }

        $reviews = $query->orderBy('created_at', 'desc')->paginate(25)->withQueryString();
        return view('admin.reviews.index', compact('reviews', 'search', 'status', 'rating'));
    }

    public function approve(Review $review)
    {
        $review->update(['is_approved' => true]);
        $this->recalculateProductRating($review->product);
        return back()->with('success', 'Отзыв одобрен');
    }

    public function unapprove(Review $review)
    {
        $review->update(['is_approved' => false]);
        $this->recalculateProductRating($review->product);
        return back()->with('success', 'Отзыв скрыт (возвращён на модерацию)');
    }

    public function destroy(Review $review)
    {
        $product = $review->product;
        $review->delete();
        $this->recalculateProductRating($product);
        return back()->with('success', 'Отзыв удален');
    }

    private function recalculateProductRating($product): void
    {
        if (!$product) {
            return;
        }
        $avgRating = Review::where('product_id', $product->id)->where('is_approved', true)->avg('rating') ?: 5.0;
        $count = Review::where('product_id', $product->id)->where('is_approved', true)->count();
        $product->update([
            'rating' => round($avgRating, 2),
            'reviews_count' => $count,
        ]);
    }
}
