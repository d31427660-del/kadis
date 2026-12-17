@extends('layouts.app')

@section('title', 'KADIS — Восстановление пароля')

@section('content')
<div class="page-shell" style="display: flex; align-items: center; justify-content: center; background: var(--bg-subtle);">
    <div style="width: 100%; max-width: 450px; padding: 0 1.25rem;">
        <div class="editorial-card" style="padding: 2.5rem 2.25rem; text-align: left;">
            <div style="text-align: center; margin-bottom: 1rem;">
                <span class="nav-logo" style="font-size: 1.65rem;">KAD<span>I</span>S</span>
            </div>
            <h1 style="font-size: 1.35rem; font-weight: 500; color: var(--ink); margin-bottom: 0.6rem; text-align: center;">Восстановление пароля</h1>
            <p style="font-size: 0.82rem; color: var(--ink-muted); line-height: 1.6; margin-bottom: 1.75rem; text-align: center;">
                Введите email, указанный при регистрации — мы отправим ссылку для создания нового пароля.
            </p>

            @if(session('status'))
                <div style="background: rgba(53,104,53,0.08); border: 1px solid var(--success); color: var(--success); font-size: 0.78rem; padding: 0.85rem; border-radius: 4px; margin-bottom: 1.25rem; line-height: 1.4;">
                    {{ session('status') }}
                </div>
            @endif

            @if($errors->any())
                <div style="background: rgba(158,63,71,0.06); border: 1px solid var(--danger); color: var(--danger); font-size: 0.78rem; padding: 0.85rem; border-radius: 4px; margin-bottom: 1.25rem; line-height: 1.4;">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('password.email') }}">
                @csrf
                <div class="auth-form-group" style="margin-bottom: 1.4rem;">
                    <label class="auth-form-label">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" required class="auth-form-control">
                </div>
                <button type="submit" class="auth-form-btn">Отправить ссылку</button>
            </form>

            <div style="margin-top: 1.4rem; text-align: center;">
                <a href="{{ route('login') }}" style="font-size: 0.78rem; color: var(--ink-muted); text-decoration: none;">← Вернуться ко входу</a>
            </div>
        </div>
    </div>
</div>
@endsection
