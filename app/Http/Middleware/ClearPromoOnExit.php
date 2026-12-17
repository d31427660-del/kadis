<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Symfony\Component\HttpFoundation\Response;

class ClearPromoOnExit
{
    /**
     * Clear active promo code only when the customer navigates away from /checkout
     * to another full HTML page (never on background /api/*, /storage/*, or AJAX requests).
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (
            $request->isMethod('GET') &&
            !$request->expectsJson() &&
            !$request->ajax() &&
            !$request->is('checkout', 'checkout/*', 'api/*', 'storage/*', 'admin', 'admin/*', 'up')
        ) {
            Session::forget('promo');
        }

        return $next($request);
    }
}
