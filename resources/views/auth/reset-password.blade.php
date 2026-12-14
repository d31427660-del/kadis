@extends('layouts.app')

@section('title', 'KADIS — Новый пароль')

@section('content')
<div style="padding-top: 150px; padding-bottom: 6rem; background: #FAF9F6; min-height: 100vh; display: flex; align-items: center; justify-content: center;">
    <div style="width: 100%; max-width: 460px; padding: 0 1.5rem;">
        <div style="background: #fff; border: 0.5px solid rgba(168,130,62,0.25); border-radius: 12px; padding: 3rem 2.5rem; box-shadow: 0 10px 40px rgba(30,15,18,0.03); text-align: left;">
            <div style="font-family: var(--serif); font-size: 2rem; font-weight: 300; letter-spacing: 0.2em; color: var(--burgundy); margin-bottom: 0.8rem; text-align: center;">
                KAD<span style="color: var(--champagne);">I</span>S
            </div>
            <h1 style="font-family: var(--serif); font-size: 1.5rem; font-weight: 400; color: var(--burgundy); margin-bottom: 1.5rem; text-align: center;">Создание нового пароля</h1>

            @if($errors->any())
                <div style="background: rgba(139,67,86,0.06); border: 0.5px solid var(--rose-dark); color: var(--rose-dark); font-size: 0.78rem; padding: 0.85rem; border-radius: 4px; margin-bottom: 1.5rem; line-height: 1.4;">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('password.update') }}">
                @csrf
                <input type="hidden" name="token" value="{{ $token }}">
                <div style="margin-bottom: 1.2rem;">
                    <label style="display: block; font-size: 0.72rem; letter-spacing: 0.05em; text-transform: uppercase; color: var(--text-muted); margin-bottom: 0.4rem; font-weight: 500;">Email</label>
                    <input type="email" name="email" value="{{ old('email', $email) }}" required style="width: 100%; border: 0.5px solid rgba(168,130,62,0.3); background: #FAF9F6; padding: 0.8rem 1rem; border-radius: 4px; color: var(--burgundy); font-size: 0.88rem; outline: none;">
                </div>
                <div style="margin-bottom: 1.2rem;">
                    <label style="display: block; font-size: 0.72rem; letter-spacing: 0.05em; text-transform: uppercase; color: var(--text-muted); margin-bottom: 0.4rem; font-weight: 500;">Новый пароль (минимум 6 символов)</label>
                    <input type="password" name="password" minlength="6" required style="width: 100%; border: 0.5px solid rgba(168,130,62,0.3); background: #FAF9F6; padding: 0.8rem 1rem; border-radius: 4px; color: var(--burgundy); font-size: 0.88rem; outline: none;">
                </div>
                <div style="margin-bottom: 1.8rem;">
                    <label style="display: block; font-size: 0.72rem; letter-spacing: 0.05em; text-transform: uppercase; color: var(--text-muted); margin-bottom: 0.4rem; font-weight: 500;">Подтвердите пароль</label>
                    <input type="password" name="password_confirmation" minlength="6" required style="width: 100%; border: 0.5px solid rgba(168,130,62,0.3); background: #FAF9F6; padding: 0.8rem 1rem; border-radius: 4px; color: var(--burgundy); font-size: 0.88rem; outline: none;">
                </div>
                <button type="submit" class="btn-primary" style="width: 100%; height: 48px; border-radius: 4px; justify-content: center; background: var(--burgundy); color: #fff;">
                    Сохранить пароль
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
