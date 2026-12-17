@extends('layouts.admin')

@section('title', 'KADIS — Профиль администратора')
@section('page_title', 'Профиль и безопасность')

@section('content')
<div class="admin-split-grid" style="grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));">
  <!-- Profile Info -->
  <div class="card">
    <div class="card-title">Основные данные</div>
    <form method="POST" action="{{ route('admin.profile.update') }}">
      @csrf
      <div class="form-group">
        <label class="form-label">Имя администратора *</label>
        <input type="text" name="name" class="form-control" value="{{ old('name', $admin->name) }}" required>
      </div>
      <div class="form-group">
        <label class="form-label">Email для входа *</label>
        <input type="email" name="email" class="form-control" value="{{ old('email', $admin->email) }}" required>
      </div>
      <div class="form-group" style="font-size:12px; color:var(--mid);">
        Последний вход: <strong>{{ $admin->last_login ? $admin->last_login->format('d.m.Y H:i') : '—' }}</strong>
      </div>
      <button type="submit" class="btn btn-primary">Сохранить данные</button>
    </form>
  </div>

  <!-- Password Change -->
  <div class="card">
    <div class="card-title">Смена пароля</div>
    <form method="POST" action="{{ route('admin.profile.password') }}">
      @csrf
      <div class="form-group">
        <label class="form-label">Текущий пароль *</label>
        <input type="password" name="current_password" class="form-control" autocomplete="current-password" required>
      </div>
      <div class="form-group">
        <label class="form-label">Новый пароль (минимум 8 символов) *</label>
        <input type="password" name="password" class="form-control" autocomplete="new-password" minlength="8" required>
      </div>
      <div class="form-group">
        <label class="form-label">Подтверждение нового пароля *</label>
        <input type="password" name="password_confirmation" class="form-control" autocomplete="new-password" minlength="8" required>
      </div>
      <button type="submit" class="btn btn-primary">Изменить пароль</button>
    </form>
  </div>
</div>
@endsection
