@extends('layouts.admin')

@section('title', 'KADIS — Редактировать промокод')
@section('page_title', 'Редактировать промокод')

@section('content')
<div class="card" style="max-width:500px;">
  <form method="POST" action="{{ route('admin.promo_codes.update', $promoCode->id) }}">
    @csrf

    <div class="form-group">
      <label class="form-label">Код (промокод) *</label>
      <input type="text" name="code" class="form-control" value="{{ old('code', $promoCode->code) }}" style="text-transform:uppercase;" required>
    </div>

    <div class="form-group">
      <label class="form-label">Тип скидки *</label>
      <select name="discount_type" id="editPromoType" class="form-control" onchange="document.getElementById('editPromoVal').max = this.value === 'percent' ? 100 : ''" required>
        <option value="percent" @if(old('discount_type', $promoCode->discount_type) === 'percent') selected @endif>Процент (%)</option>
        <option value="fixed" @if(old('discount_type', $promoCode->discount_type) === 'fixed') selected @endif>Фиксированная сумма (р.)</option>
      </select>
    </div>

    <div class="form-group">
      <label class="form-label">Значение скидки *</label>
      <input type="number" name="discount_value" id="editPromoVal" class="form-control" value="{{ old('discount_value', $promoCode->discount_value) }}" step="0.01" min="0.01" @if(old('discount_type', $promoCode->discount_type) === 'percent') max="100" @endif required>
    </div>

    <div class="form-group">
      <label class="form-label">Минимальная сумма заказа *</label>
      <input type="number" name="min_order" class="form-control" value="{{ old('min_order', $promoCode->min_order) }}" step="0.01" min="0" required>
    </div>

    <div class="form-group">
      <label class="form-label">Лимит использований</label>
      <input type="number" name="max_uses" class="form-control" value="{{ old('max_uses', $promoCode->max_uses) }}" min="1">
    </div>

    <div class="form-group">
      <label class="form-label">Срок действия до</label>
      <input type="date" name="expires_at" class="form-control" value="{{ old('expires_at', $promoCode->expires_at ? $promoCode->expires_at->format('Y-m-d') : '') }}">
    </div>

    <div class="form-group">
      <label style="display:flex; align-items:center; gap:.5rem; cursor:pointer;">
        <input type="checkbox" name="is_active" value="1" @if($promoCode->is_active) checked @endif style="accent-color:var(--gold);">
        <span>Активен</span>
      </label>
    </div>

    <div style="margin-top:2rem; display:flex; gap:1rem;">
      <button type="submit" class="btn btn-primary">Сохранить изменения</button>
      <a href="{{ route('admin.promo_codes.index') }}" class="btn">Отмена</a>
    </div>
  </form>
</div>
@endsection
