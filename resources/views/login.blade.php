@extends('layouts.app')

@section('title', 'KADIS — Вход и Регистрация')
@section('meta_description', 'Вход и регистрация в личном кабинете интернет-магазина косметики KADIS. Управляйте заказами, накапливайте бонусные баллы и получайте скидки.')

@section('content')
<div style="padding-top: 3rem; padding-bottom: 6rem; background: #FAF9F6; min-height: 100vh; display: flex; align-items: center; justify-content: center;">
    <div style="width: 100%; max-width: 460px; padding: 0 1.5rem;">
        <div style="background: #fff; border: 0.5px solid rgba(168,130,62,0.25); border-radius: 12px; padding: 3rem 2.5rem; box-shadow: 0 10px 40px rgba(30,15,18,0.03); text-align: center; position: relative; overflow: hidden;">
            
            <!-- Elegant Top Logo/Brand Accent -->
            <div style="font-family: var(--serif); font-size: 2.2rem; font-weight: 300; letter-spacing: 0.2em; color: var(--burgundy); margin-bottom: 2rem;">
                KAD<span style="color: var(--champagne);">I</span>S
            </div>

            @if(session('status'))
                <div style="background: rgba(61,107,46,0.08); border: 0.5px solid #3D6B2E; color: #3D6B2E; font-family: var(--sans); font-size: 0.78rem; padding: 0.8rem; border-radius: 4px; margin-bottom: 1.5rem; line-height: 1.4; text-align: left;">
                    {{ session('status') }}
                </div>
            @endif
            @if(session('error'))
                <div style="background: rgba(139,67,86,0.06); border: 0.5px solid var(--rose-dark); color: var(--rose-dark); font-family: var(--sans); font-size: 0.78rem; padding: 0.8rem; border-radius: 4px; margin-bottom: 1.5rem; line-height: 1.4; text-align: left;">
                    {{ session('error') }}
                </div>
            @endif

            <!-- Tab Headers -->
            <div style="display: flex; border-bottom: 0.5px solid rgba(168,130,62,0.15); margin-bottom: 2.5rem;">
                <button id="tabBtnLogin" onclick="switchAuthTab('login')" style="flex: 1; padding: 0.8rem 0; border: none; background: none; font-family: var(--sans); font-size: 0.82rem; font-weight: 600; letter-spacing: 0.1em; text-transform: uppercase; color: var(--burgundy); border-bottom: 2px solid var(--burgundy); cursor: pointer; transition: all 0.25s; outline: none;">
                    Вход
                </button>
                <button id="tabBtnRegister" onclick="switchAuthTab('register')" style="flex: 1; padding: 0.8rem 0; border: none; background: none; font-family: var(--sans); font-size: 0.82rem; font-weight: 500; letter-spacing: 0.1em; text-transform: uppercase; color: var(--text-muted); border-bottom: 2px solid transparent; cursor: pointer; transition: all 0.25s; outline: none;">
                    Регистрация
                </button>
            </div>

            <!-- LOGIN FORM -->
            <form id="loginForm" onsubmit="handleLoginPageLoginSubmit(event)" style="display: block; text-align: left;">
                <div id="login-error" style="display: none; background: rgba(139,67,86,0.06); border: 0.5px solid var(--rose-dark); color: var(--rose-dark); font-family: var(--sans); font-size: 0.78rem; padding: 0.8rem; border-radius: 4px; margin-bottom: 1.5rem; line-height: 1.4;"></div>
                
                <div style="margin-bottom: 1.5rem;">
                    <label style="display: block; font-family: var(--sans); font-size: 0.72rem; letter-spacing: 0.05em; text-transform: uppercase; color: var(--text-muted); margin-bottom: 0.4rem; font-weight: 500;">Email</label>
                    <input type="email" name="email" required style="width: 100%; border: 0.5px solid rgba(168,130,62,0.3); background: #FAF9F6; padding: 0.8rem 1rem; border-radius: 4px; color: var(--burgundy); font-family: var(--sans); font-size: 0.88rem; outline: none; transition: border-color 0.2s;" onfocus="this.style.borderColor='var(--burgundy)'" onblur="this.style.borderColor='rgba(168,130,62,0.3)'">
                </div>

                <div style="margin-bottom: 2rem;">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.4rem;">
                        <label style="display: block; font-family: var(--sans); font-size: 0.72rem; letter-spacing: 0.05em; text-transform: uppercase; color: var(--text-muted); margin: 0; font-weight: 500;">Пароль</label>
                        <a href="{{ route('password.request') }}" style="font-family: var(--sans); font-size: 0.72rem; color: var(--champagne); text-decoration: none;">Забыли пароль?</a>
                    </div>
                    <input type="password" name="password" required style="width: 100%; border: 0.5px solid rgba(168,130,62,0.3); background: #FAF9F6; padding: 0.8rem 1rem; border-radius: 4px; color: var(--burgundy); font-family: var(--sans); font-size: 0.88rem; outline: none; transition: border-color 0.2s;" onfocus="this.style.borderColor='var(--burgundy)'" onblur="this.style.borderColor='rgba(168,130,62,0.3)'">
                </div>

                <button type="submit" class="btn-primary" style="width: 100%; height: 48px; border-radius: 4px; justify-content: center; display: inline-flex; align-items: center; font-family: var(--sans); font-size: 0.78rem; letter-spacing: 0.15em; text-transform: uppercase; font-weight: 600; cursor: pointer; border: none; background: var(--burgundy); color: #fff; transition: background 0.2s;" onmouseover="this.style.background='var(--champagne)';" onmouseout="this.style.background='var(--burgundy)';">
                    Войти
                </button>
            </form>

            <!-- REGISTER FORM -->
            <form id="registerForm" onsubmit="handleLoginPageRegisterSubmit(event)" style="display: none; text-align: left;">
                <div id="register-error" style="display: none; background: rgba(139,67,86,0.06); border: 0.5px solid var(--rose-dark); color: var(--rose-dark); font-family: var(--sans); font-size: 0.78rem; padding: 0.8rem; border-radius: 4px; margin-bottom: 1.5rem; line-height: 1.4;"></div>
                
                <div style="margin-bottom: 1.2rem;">
                    <label style="display: block; font-family: var(--sans); font-size: 0.72rem; letter-spacing: 0.05em; text-transform: uppercase; color: var(--text-muted); margin-bottom: 0.4rem; font-weight: 500;">Ваше имя</label>
                    <input type="text" name="name" required style="width: 100%; border: 0.5px solid rgba(168,130,62,0.3); background: #FAF9F6; padding: 0.8rem 1rem; border-radius: 4px; color: var(--burgundy); font-family: var(--sans); font-size: 0.88rem; outline: none; transition: border-color 0.2s;" onfocus="this.style.borderColor='var(--burgundy)'" onblur="this.style.borderColor='rgba(168,130,62,0.3)'">
                </div>

                <div style="margin-bottom: 1.2rem;">
                    <label style="display: block; font-family: var(--sans); font-size: 0.72rem; letter-spacing: 0.05em; text-transform: uppercase; color: var(--text-muted); margin-bottom: 0.4rem; font-weight: 500;">Email</label>
                    <input type="email" name="email" required style="width: 100%; border: 0.5px solid rgba(168,130,62,0.3); background: #FAF9F6; padding: 0.8rem 1rem; border-radius: 4px; color: var(--burgundy); font-family: var(--sans); font-size: 0.88rem; outline: none; transition: border-color 0.2s;" onfocus="this.style.borderColor='var(--burgundy)'" onblur="this.style.borderColor='rgba(168,130,62,0.3)'">
                </div>

                <div style="margin-bottom: 1.2rem;">
                    <label style="display: block; font-family: var(--sans); font-size: 0.72rem; letter-spacing: 0.05em; text-transform: uppercase; color: var(--text-muted); margin-bottom: 0.4rem; font-weight: 500;">Телефон</label>
                    <input type="text" name="phone" placeholder="+375 (XX) XXX-XX-XX" style="width: 100%; border: 0.5px solid rgba(168,130,62,0.3); background: #FAF9F6; padding: 0.8rem 1rem; border-radius: 4px; color: var(--burgundy); font-family: var(--sans); font-size: 0.88rem; outline: none; transition: border-color 0.2s;" onfocus="this.style.borderColor='var(--burgundy)'" onblur="this.style.borderColor='rgba(168,130,62,0.3)'">
                </div>

                <div style="margin-bottom: 1.8rem;">
                    <label style="display: block; font-family: var(--sans); font-size: 0.72rem; letter-spacing: 0.05em; text-transform: uppercase; color: var(--text-muted); margin-bottom: 0.4rem; font-weight: 500;">Пароль (минимум 6 символов)</label>
                    <input type="password" name="password" minlength="6" required style="width: 100%; border: 0.5px solid rgba(168,130,62,0.3); background: #FAF9F6; padding: 0.8rem 1rem; border-radius: 4px; color: var(--burgundy); font-family: var(--sans); font-size: 0.88rem; outline: none; transition: border-color 0.2s;" onfocus="this.style.borderColor='var(--burgundy)'" onblur="this.style.borderColor='rgba(168,130,62,0.3)'">
                </div>

                <button type="submit" class="btn-primary" style="width: 100%; height: 48px; border-radius: 4px; justify-content: center; display: inline-flex; align-items: center; font-family: var(--sans); font-size: 0.78rem; letter-spacing: 0.15em; text-transform: uppercase; font-weight: 600; cursor: pointer; border: none; background: var(--burgundy); color: #fff; transition: background 0.2s;" onmouseover="this.style.background='var(--champagne)';" onmouseout="this.style.background='var(--burgundy)';">
                    Создать аккаунт
                </button>
            </form>

            @if(!empty(config('services.google.client_id')) && !empty(config('services.google.client_secret')))
            <!-- Separator and Google Login -->
            <div style="margin-top: 1.5rem; display: flex; align-items: center; justify-content: center; gap: 10px;">
                <span style="flex: 1; height: 1.5px; background: rgba(168,130,62,0.15);"></span>
                <span style="font-family: var(--sans); font-size: 0.72rem; text-transform: uppercase; color: var(--text-muted); letter-spacing: 0.05em;">или</span>
                <span style="flex: 1; height: 1.5px; background: rgba(168,130,62,0.15);"></span>
            </div>

            <a href="{{ route('auth.google.redirect') }}" style="margin-top: 1.5rem; width: 100%; height: 48px; border-radius: 4px; display: inline-flex; align-items: center; justify-content: center; gap: 10px; font-family: var(--sans); font-size: 0.78rem; letter-spacing: 0.05em; text-decoration: none; border: 0.5px solid rgba(168,130,62,0.3); background: #fff; color: var(--burgundy); transition: all 0.2s;" onmouseover="this.style.background='#FAF9F6'; this.style.borderColor='var(--burgundy)';" onmouseout="this.style.background='#fff'; this.style.borderColor='rgba(168,130,62,0.3)';">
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
        btnLogin.style.color = 'var(--burgundy)';
        btnLogin.style.borderBottomColor = 'var(--burgundy)';
        btnLogin.style.fontWeight = '600';
        btnRegister.style.color = 'var(--text-muted)';
        btnRegister.style.borderBottomColor = 'transparent';
        btnRegister.style.fontWeight = '500';
    } else {
        loginForm.style.display = 'none';
        registerForm.style.display = 'block';
        btnRegister.style.color = 'var(--burgundy)';
        btnRegister.style.borderBottomColor = 'var(--burgundy)';
        btnRegister.style.fontWeight = '600';
        btnLogin.style.color = 'var(--text-muted)';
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
