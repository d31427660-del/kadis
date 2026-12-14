<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PromoCode;
use Illuminate\Http\Request;

class PromoCodeController extends Controller
{
    public function index()
    {
        $promoCodes = PromoCode::orderBy('created_at', 'desc')->get();
        return view('admin.promo_codes.index', compact('promoCodes'));
    }

    public function store(Request $request)
    {
        $maxDiscount = $request->discount_type === 'percent' ? '|max:100' : '';

        $request->validate([
            'code' => 'required|string|max:30|unique:promo_codes,code',
            'discount_type' => 'required|in:percent,fixed',
            'discount_value' => 'required|numeric|min:0.01' . $maxDiscount,
            'min_order' => 'required|numeric|min:0',
            'max_uses' => 'nullable|integer|min:1',
            'expires_at' => 'nullable|date|after_or_equal:today',
        ]);

        PromoCode::create([
            'code' => strtoupper($request->code),
            'discount_type' => $request->discount_type,
            'discount_value' => $request->discount_value,
            'min_order' => $request->min_order,
            'max_uses' => $request->max_uses,
            'expires_at' => $request->expires_at,
            'is_active' => true,
        ]);

        return redirect()->route('admin.promo_codes.index')->with('success', 'Промокод добавлен');
    }

    public function edit(PromoCode $promoCode)
    {
        return view('admin.promo_codes.edit', compact('promoCode'));
    }

    public function update(Request $request, PromoCode $promoCode)
    {
        $maxDiscount = $request->discount_type === 'percent' ? '|max:100' : '';
        $expiresRule = $request->has('is_active') ? 'nullable|date|after_or_equal:today' : 'nullable|date';

        $request->validate([
            'code' => 'required|string|max:30|unique:promo_codes,code,' . $promoCode->id,
            'discount_type' => 'required|in:percent,fixed',
            'discount_value' => 'required|numeric|min:0.01' . $maxDiscount,
            'min_order' => 'required|numeric|min:0',
            'max_uses' => 'nullable|integer|min:1',
            'expires_at' => $expiresRule,
        ]);

        $promoCode->update([
            'code' => strtoupper($request->code),
            'discount_type' => $request->discount_type,
            'discount_value' => $request->discount_value,
            'min_order' => $request->min_order,
            'max_uses' => $request->max_uses,
            'expires_at' => $request->expires_at,
            'is_active' => $request->has('is_active'),
        ]);

        return redirect()->route('admin.promo_codes.index')->with('success', 'Промокод обновлен');
    }

    public function toggle(PromoCode $promoCode)
    {
        $promoCode->update(['is_active' => !$promoCode->is_active]);
        return back()->with('success', 'Статус промокода изменён');
    }

    public function destroy(PromoCode $promoCode)
    {
        $promoCode->delete();
        return redirect()->route('admin.promo_codes.index')->with('success', 'Промокод удалён');
    }
}
