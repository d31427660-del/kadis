@extends('layouts.admin')

@section('title', 'KADIS — Настройки магазина')
@section('page_title', 'Настройки магазина')

@section('content')
<div class="admin-2col-grid">
  <!-- Main Settings Form -->
  <div class="card">
    <div class="card-title">Контакты и условия доставки</div>
    <form method="POST" action="{{ route('admin.settings.update') }}">
      @csrf
      <div class="form-grid">
        <div class="form-group">
          <label class="form-label">Телефон магазина *</label>
          <input type="text" name="store_phone" class="form-control" value="{{ old('store_phone', $settings['store_phone']) }}" required>
        </div>
        <div class="form-group">
          <label class="form-label">Email магазина *</label>
          <input type="email" name="store_email" class="form-control" value="{{ old('store_email', $settings['store_email']) }}" required>
        </div>
      </div>

      <div class="form-grid">
        <div class="form-group">
          <label class="form-label">Адрес самовывоза *</label>
          <input type="text" name="store_address" class="form-control" value="{{ old('store_address', $settings['store_address']) }}" required>
        </div>
        <div class="form-group">
          <label class="form-label">Время работы *</label>
          <input type="text" name="store_hours" class="form-control" value="{{ old('store_hours', $settings['store_hours']) }}" required>
        </div>
      </div>

      <div class="form-grid">
        <div class="form-group">
          <label class="form-label">Instagram (ссылка)</label>
          <input type="url" name="store_instagram" class="form-control" value="{{ old('store_instagram', $settings['store_instagram']) }}">
        </div>
        <div class="form-group">
          <label class="form-label">Facebook (ссылка)</label>
          <input type="url" name="store_facebook" class="form-control" value="{{ old('store_facebook', $settings['store_facebook']) }}">
        </div>
      </div>

      <div style="border-top:1px solid var(--border); margin:1.25rem 0; padding-top:1.25rem;">
        <div class="card-title" style="margin-bottom:14px;">Тарифы доставки (BYN)</div>
        <div class="form-grid">
          <div class="form-group">
            <label class="form-label">Курьер по Минску (р.) *</label>
            <input type="number" step="0.01" min="0" name="shipping_courier" class="form-control" value="{{ old('shipping_courier', $settings['shipping_courier']) }}" required>
          </div>
          <div class="form-group">
            <label class="form-label">Белпочта (р.) *</label>
            <input type="number" step="0.01" min="0" name="shipping_belpost" class="form-control" value="{{ old('shipping_belpost', $settings['shipping_belpost']) }}" required>
          </div>
          <div class="form-group">
            <label class="form-label">Европочта (р.) *</label>
            <input type="number" step="0.01" min="0" name="shipping_europost" class="form-control" value="{{ old('shipping_europost', $settings['shipping_europost']) }}" required>
          </div>
          <div class="form-group">
            <label class="form-label">Бесплатная доставка от (р.) *</label>
            <input type="number" step="0.01" min="0" name="free_shipping_threshold" class="form-control" value="{{ old('free_shipping_threshold', $settings['free_shipping_threshold']) }}" required>
          </div>
        </div>
      </div>

      <button type="submit" class="btn btn-primary">Сохранить настройки</button>
    </form>
  </div>

  <!-- Telegram Diagnostic Card -->
  <div class="card">
    <div class="card-title">Telegram-уведомления</div>
    <p style="font-size:12px; color:var(--mid); line-height:1.6; margin-bottom:1rem;">
      Статус конфигурации в <code>.env</code>:
      @if($telegramConfigured)
        <span class="badge badge-delivered" style="margin-left:6px;">Настроен</span>
      @else
        <span class="badge badge-cancelled" style="margin-left:6px;">Не задан токен/чат</span>
      @endif
    </p>
    <p style="font-size:11px; color:var(--light); line-height:1.6; margin-bottom:1.25rem;">
      Нажмите кнопку ниже, чтобы отправить тестовое сообщение менеджеру и убедиться, что бот корректно присылает заказы.
    </p>
    <form method="POST" action="{{ route('admin.settings.test_telegram') }}">
      @csrf
      <button type="submit" class="btn btn-primary" style="width:100%;">🔔 Проверить Telegram-уведомления</button>
    </form>
  </div>
</div>
@endsection
