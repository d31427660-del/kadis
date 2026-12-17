@extends('layouts.app')

@section('title', 'KADIS — Вход и Регистрация')
@section('meta_description', 'Вход и регистрация в личном кабинете интернет-магазина косметики KADIS. Управляйте заказами, накапливайте бонусные баллы и получайте скидки.')

@section('content')
<div class="page-shell" style="display: flex; align-items: center; justify-content: center; background: var(--bg-subtle);">
    <div style="width: 100%; max-width: 450px; padding: 0 1.25rem;">
        <div class="editorial-card" style="padding: 2.5rem 2.25rem; text-align: center;">
            <div class="nav-logo" style="font-size: 1.7rem; margin-bottom: 1.75rem;">KAD<span>I</span>S</div>

            @if(session('status'))
                <div style="background: rgba(53,104,53,0.08); border: 1px solid var(--success); color: var(--success); font-size: 0.78rem; padding: 0.8rem; border-radius: 4px; margin-bottom: 1.25rem; line-height: 1.45; text-align: left;">
                    {{ session('status') }}
                </div>
            @endif
            @if(session('error'))
                <div style="background: rgba(158,63,71,0.06); border: 1px solid var(--danger); color: var(--danger); font-size: 0.78rem; padding: 0.8rem; border-radius: 4px; margin-bottom: 1.25rem; line-height: 1.45; text-align: left;">
                    {{ session('error') }}
                </div>
            @endif

            <!-- Tab Headers -->
            <div style="display: flex; border-bottom: 1px solid var(--hairline); margin-bottom: 2rem;">
                <button id="tabBtnLogin" onclick="switchAuthTab('login')" style="flex: 1; padding: 0.75rem 0; border: none; background: none; font-family: var(--sans); font-size: 0.78rem; font-weight: 600; letter-spacing: 0.1em; text-transform: uppercase; color: var(--ink); border-bottom: 2px solid var(--accent); cursor: pointer; transition: all 0.2s; outline: none;">
                    Вход
                </button>
                <button id="tabBtnRegister" onclick="switchAuthTab('register')" style="flex: 1; padding: 0.75rem 0; border: none; background: none; font-family: var(--sans); font-size: 0.78rem; font-weight: 500; letter-spacing: 0.1em; text-transform: uppercase; color: var(--ink-muted); border-bottom: 2px solid transparent; cursor: pointer; transition: all 0.2s; outline: none;">
                    Регистрация
                </button>
            </div>

            <!-- LOGIN FORM -->
            <form id="loginForm" onsubmit="handleLoginPageLoginSubmit(event)" style="display: block; text-align: left;">
                <div id="login-error" style="display: none; background: rgba(158,63,71,0.06); border: 1px solid var(--danger); color: var(--danger); font-size: 0.78rem; padding: 0.8rem; border-radius: 4px; margin-bottom: 1.25rem; line-height: 1.4;"></div>
                
                <div class="auth-form-group">
                    <label class="auth-form-label">Email</label>
                    <input type="email" name="email" required class="auth-form-control">
                </div>

                <div class="auth-form-group" style="margin-bottom: 1.65rem;">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.4rem;">
                        <label class="auth-form-label" style="margin: 0;">Пароль</label>
                        <a href="{{ route('password.request') }}" style="font-size: 0.72rem; color: var(--accent); text-decoration: none;">Забыли пароль?</a>
                    </div>
                    <input type="password" name="password" required class="auth-form-control">
                </div>

                <button type="submit" class="auth-form-btn">Войти</button>
            </form>

            <!-- REGISTER FORM -->
            <form id="registerForm" onsubmit="handleLoginPageRegisterSubmit(event)" style="display: none; text-align: left;">
                <div id="register-error" style="display: none; background: rgba(158,63,71,0.06); border: 1px solid var(--danger); color: var(--danger); font-size: 0.78rem; padding: 0.8rem; border-radius: 4px; margin-bottom: 1.25rem; line-height: 1.4;"></div>
                
                <div class="auth-form-group">
                    <label class="auth-form-label">Ваше имя</label>
                    <input type="text" name="name" required class="auth-form-control">
                </div>

                <div class="auth-form-group">
                    <label class="auth-form-label">Email</label>
                    <input type="email" name="email" required class="auth-form-control">
                </div>

                <div class="auth-form-group">
                    <label class="auth-form-label">Телефон</label>
                    <input type="text" name="phone" placeholder="+375 (XX) XXX-XX-XX" class="auth-form-control">
                </div>

                <div class="auth-form-group" style="margin-bottom: 1.5rem;">
                    <label class="auth-form-label">Пароль (минимум 6 символов)</label>
                    <input type="password" name="password" minlength="6" required class="auth-form-control">
                </div>

                <button type="submit" class="auth-form-btn">Создать аккаунт</button>
            </form>

            @if(!empty(config('services.google.client_id')) && !empty(config('services.google.client_secret')))
            <!-- Separator and Google Login -->
            <div style="margin-top: 1.5rem; display: flex; align-items: center; justify-content: center; gap: 10px;">
                <span style="flex: 1; height: 1px; background: var(--hairline);"></span>
                <span style="font-size: 0.7rem; text-transform: uppercase; color: var(--ink-muted); letter-spacing: 0.08em;">или</span>
                <span style="flex: 1; height: 1px; background: var(--hairline);"></span>
            </div>

            <a href="{{ route('auth.google.redirect') }}" class="btn-secondary-outline" style="margin-top: 1.25rem; width: 100%; height: 46px; text-transform: none; letter-spacing: 0.02em; font-size: 0.82rem;">
                <svg width="18" height="18" viewBox="0 0 18 18">
                    <path d="M17.64 9.2c0-.637-.057-1.251-.164-1.84H9v3.481h4.844c-.209 1.125-.843 2.078-1.796 2.717v2.258h2.908c1.702-1.567 2.684-3.874 2.684-6.615z" fill="#4285F4"/>
                    <path d="M9 18c2.43 0 4.467-.806 5.956-2.18l-2.908-2.259c-.806.54-1.837.86-3.048.86-2.344 0-4.328-1.584-5.036-3.711H.957v2.332A8.997 8.997 0 0 0 9 18z" fill="#34A853"/>
                    <path d="M3.964 10.71a5.41 5.41 0 0 1-.282-1.71c0-.593.102-1.17.282-1.71V4.958H.957A8.996 8.996 0 0 0 0 9c0 1.452.348 2.827.957 4.042l3.007-2.332z" fill="#FBBC05"/>
                    <path d="M9 3.58c1.321 0 2.508.454 3.44 1.345l2.582-2.58C13.463.806 11.426 0 9 0A8.997 8.997 0 0 0 .957 4.958L3.964 7.29C4.672 5.163 6.656 3.58 9 3.58z" fill="#EA4335"/>
                </svg>
                Войти через Google
            </a>
            @endif
        </div>
    </div>
</div>

<script>
function switchAuthTab(tab) {
    const loginForm = document.getElementById('loginForm');
    const registerForm = document.getElementById('registerForm');
    const btnLogin = document.getElementById('tabBtnLogin');
    const btnRegister = document.getElementById('tabBtnRegister');

    if (tab === 'login') {
        loginForm.style.display = 'block';
        registerForm.style.display = 'none';
        btnLogin.style.color = 'var(--ink)';
        btnLogin.style.borderBottomColor = 'var(--accent)';
        btnLogin.style.fontWeight = '600';
        btnRegister.style.color = 'var(--ink-muted)';
        btnRegister.style.borderBottomColor = 'transparent';
        btnRegister.style.fontWeight = '500';
    } else {
        loginForm.style.display = 'none';
        registerForm.style.display = 'block';
        btnRegister.style.color = 'var(--ink)';
        btnRegister.style.borderBottomColor = 'var(--accent)';
        btnRegister.style.fontWeight = '600';
        btnLogin.style.color = 'var(--ink-muted)';
        btnLogin.style.borderBottomColor = 'transparent';
        btnLogin.style.fontWeight = '500';
    }
}

async function handleLoginPageLoginSubmit(event) {
    event.preventDefault();
    const errorEl = document.getElementById('login-error');
    errorEl.style.display = 'none';

    const formData = new FormData(event.target);
    const data = {};
    formData.forEach((value, key) => data[key] = value);

    const res = await apiPost('/api/auth/login', data);
    if (res.success) {
        window.location.href = '{{ route("profile") }}';
    } else {
        errorEl.textContent = res.error || 'Неверный логин или пароль';
        errorEl.style.display = 'block';
    }
}

async function handleLoginPageRegisterSubmit(event) {
    event.preventDefault();
    const errorEl = document.getElementById('register-error');
    errorEl.style.display = 'none';

    const formData = new FormData(event.target);
    const data = {};
    formData.forEach((value, key) => data[key] = value);

    const res = await apiPost('/api/auth/register', data);
    if (res.success) {
        window.location.href = '{{ route("profile") }}';
    } else {
        let errText = res.error || res.message || 'Произошла ошибка при регистрации';
        if (res.errors && typeof res.errors === 'object') {
            errText = Object.values(res.errors).flat().join(' ');
        }
        errorEl.textContent = errText;
        errorEl.style.display = 'block';
    }
}
</script>
@endsection
