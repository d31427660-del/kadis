@extends('layouts.admin')

@section('title', 'KADIS — Промокоды')
@section('page_title', 'Промокоды')

@section('content')
<div class="admin-filter-bar" style="justify-content:flex-end;">
  <button type="button" class="btn btn-primary" onclick="const el=document.getElementById('addPromoPanel'); el.open = !el.open;">+ Создать промокод</button>
</div>

<details id="addPromoPanel" class="card" style="margin-bottom:1.25rem;" @if($errors->any()) open @endif>
  <summary style="cursor:pointer; font-size:14px; font-weight:500; color:var(--dark); list-style:none;">➕ Новый промокод</summary>
  <form method="POST" action="{{ route('admin.promo_codes.store') }}" style="margin-top:16px;">
    @csrf
    <div class="form-grid">
      <div class="form-group">
        <label class="form-label">Код (промокод) *</label>
        <input type="text" name="code" class="form-control" placeholder="Например: WELCOME10" style="text-transform:uppercase;" required>
      </div>
      <div class="form-group">
        <label class="form-label">Тип скидки *</label>
        <select name="discount_type" id="promoDiscountType" class="form-control" onchange="syncPromoMax('promoDiscountType','promoDiscountValue')" required>
          <option value="percent">Процент (%)</option>
          <option value="fixed">Фиксированная сумма (р.)</option>
        </select>
      </div>
      <div class="form-group">
        <label class="form-label">Значение скидки *</label>
        <input type="number" name="discount_value" id="promoDiscountValue" class="form-control" placeholder="10" step="0.01" min="0.01" max="100" required>
      </div>
      <div class="form-group">
        <label class="form-label">Минимальная сумма заказа *</label>
        <input type="number" name="min_order" class="form-control" value="0" step="0.01" min="0" required>
      </div>
      <div class="form-group">
        <label class="form-label">Лимит использований</label>
        <input type="number" name="max_uses" class="form-control" placeholder="Без лимита" min="1">
      </div>
      <div class="form-group">
        <label class="form-label">Срок действия до</label>
        <input type="date" name="expires_at" min="{{ date('Y-m-d') }}" class="form-control">
      </div>
    </div>
    <button type="submit" class="btn btn-primary">Создать промокод</button>
  </form>
</details>

<div class="card">
  <div class="card-title">Список промокодов ({{ $promoCodes->count() }})</div>
  <div class="table-wrap">
    <table>
      <thead>
        <tr>
          <th>Код</th>
          <th>Скидка</th>
          <th>Мин. заказ</th>
          <th>Использовано / Лимит</th>
          <th>Истекает</th>
          <th>Активен</th>
          <th>Действия</th>
        </tr>
      </thead>
      <tbody>
        @foreach ($promoCodes as $pc)
        <tr>
          <td><strong>{{ $pc->code }}</strong></td>
          <td>
            @if ($pc->discount_type === 'percent')
              {{ (int)$pc->discount_value }}%
            @else
              {{ number_format($pc->discount_value, 2, ',', ' ') }} р.
            @endif
          </td>
          <td>{{ number_format($pc->min_order, 2, ',', ' ') }} р.</td>
          <td>
            {{ $pc->used_count }} / {{ $pc->max_uses ?? '∞' }}
          </td>
          <td>{{ $pc->expires_at ? $pc->expires_at->format('d.m.Y') : 'Бессрочно' }}</td>
          <td>
            <span class="badge" style="background:{{ $pc->is_active && (!$pc->expires_at || $pc->expires_at->isFuture()) ? '#D4EDDA' : '#F8D7DA' }}; color:{{ $pc->is_active && (!$pc->expires_at || $pc->expires_at->isFuture()) ? '#155724' : '#721C24' }}">
              {{ $pc->is_active && (!$pc->expires_at || $pc->expires_at->isFuture()) ? 'Да' : 'Нет' }}
            </span>
          </td>
          <td>
            <div style="display:flex; gap:.4rem; flex-wrap:nowrap;">
              <a href="{{ route('admin.promo_codes.edit', $pc->id) }}" class="btn btn-secondary btn-sm">Ред.</a>
              <form method="POST" action="{{ route('admin.promo_codes.toggle', $pc->id) }}" style="display:inline;">
                @csrf
                <button type="submit" class="btn btn-secondary btn-sm">{{ $pc->is_active ? 'Отключить' : 'Включить' }}</button>
              </form>
              <form method="POST" action="{{ route('admin.promo_codes.delete', $pc->id) }}" style="display:inline;" onsubmit="return confirm('Удалить промокод {{ $pc->code }}?')">
                @csrf
                <button type="submit" class="btn btn-danger btn-sm">Удалить</button>
              </form>
            </div>
          </td>
        </tr>
        @endforeach
        @if ($promoCodes->isEmpty())
        <tr><td colspan="7" style="text-align:center; color:#7A5A62; padding:2rem;">Промокодов пока нет</td></tr>
        @endif
      </tbody>
    </table>
  </div>
</div>
<script>
function syncPromoMax(selectId, inputId) {
  const sel = document.getElementById(selectId);
  const inp = document.getElementById(inputId);
  if (!sel || !inp) return;
  if (sel.value === 'percent') {
    inp.setAttribute('max', '100');
  } else {
    inp.removeAttribute('max');
  }
}
</script>
@endsection
