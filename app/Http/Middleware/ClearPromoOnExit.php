<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Symfony\Component\HttpFoundation\Response;

class ClearPromoOnExit
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Define paths that are allowed to keep the promo code active.
        // We include checkout page, cart APIs, and order placement API.
        $allowedPaths = [
            'checkout',
            'api/cart',
            'api/cart/add',
            'api/cart/update',
            'api/cart/remove',
            'api/cart/clear',
            'api/cart/promo',
            'api/cart/promo/remove',
            'api/order/place',
        ];

        $isAllowed = false;
        foreach ($allowedPaths as $path) {
            if ($request->is($path) || $request->is($path . '/*')) {
                $isAllowed = true;
                break;
            }
        }

        // Also allow admin routes to keep promo code intact (not applicable to customer checkout anyway)
        if ($request->is('admin') || $request->is('admin/*')) {
            $isAllowed = true;
        }

        if (!$isAllowed) {
            Session::forget('promo');
        }

        return $next($request);
    }
}
