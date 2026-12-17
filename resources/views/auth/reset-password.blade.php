@extends('layouts.app')

@section('title', 'KADIS — Новый пароль')

@section('content')
<div class="page-shell" style="display: flex; align-items: center; justify-content: center; background: var(--bg-subtle);">
    <div style="width: 100%; max-width: 450px; padding: 0 1.25rem;">
        <div class="editorial-card" style="padding: 2.5rem 2.25rem; text-align: left;">
            <div style="text-align: center; margin-bottom: 1rem;">
                <span class="nav-logo" style="font-size: 1.65rem;">KAD<span>I</span>S</span>
            </div>
            <h1 style="font-size: 1.35rem; font-weight: 500; color: var(--ink); margin-bottom: 1.5rem; text-align: center;">Создание нового пароля</h1>

            @if($errors->any())
                <div style="background: rgba(158,63,71,0.06); border: 1px solid var(--danger); color: var(--danger); font-size: 0.78rem; padding: 0.85rem; border-radius: 4px; margin-bottom: 1.25rem; line-height: 1.4;">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('password.update') }}">
                @csrf
                <input type="hidden" name="token" value="{{ $token }}">
                <div class="auth-form-group">
                    <label class="auth-form-label">Email</label>
                    <input type="email" name="email" value="{{ old('email', $email) }}" required class="auth-form-control">
                </div>
                <div class="auth-form-group">
                    <label class="auth-form-label">Новый пароль (минимум 6 символов)</label>
                    <input type="password" name="password" minlength="6" required class="auth-form-control">
                </div>
                <div class="auth-form-group" style="margin-bottom: 1.5rem;">
                    <label class="auth-form-label">Подтвердите пароль</label>
                    <input type="password" name="password_confirmation" minlength="6" required class="auth-form-control">
                </div>
                <button type="submit" class="auth-form-btn">Сохранить пароль</button>
            </form>
        </div>
    </div>
</div>
@endsection
