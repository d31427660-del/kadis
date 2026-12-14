<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>KADIS — Вход в админ-панель</title>
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;500&family=Montserrat:wght@300;400;500;600&display=swap" rel="stylesheet">
<style>
*{box-sizing:border-box;margin:0;padding:0}
:root{
  --gold:#9a7d4a;--gold-light:#c4a97d;--dark:#1a1a1a;--mid:#555;--light:#888;
  --border:#e8e8e8;--bg:#f4f4f4;--white:#fff;
  --font:'Montserrat',sans-serif;--font-s:'Cormorant Garamond',serif;
}
body{font-family:var(--font);background:linear-gradient(135deg,#1a1a1a,#2d2420);color:var(--dark);font-size:13px;min-height:100vh;display:flex;align-items:center;justify-content:center}
.login-box{background:#fff;padding:48px;width:400px;border: 1px solid rgba(154,125,74,.3);}
.login-logo{font-family:var(--font-s);font-size:40px;letter-spacing:6px;color:var(--dark);text-align:center;margin-bottom:6px;font-weight:300;}
.login-logo span{color:var(--gold);}
.login-sub{text-align:center;font-size:10px;letter-spacing:3px;text-transform:uppercase;color:var(--light);margin-bottom:36px}
.l-group{margin-bottom:18px}
.l-label{display:block;font-size:10px;letter-spacing:1.5px;text-transform:uppercase;color:var(--mid);margin-bottom:8px;font-weight:500;}
.l-inp{width:100%;border:1px solid var(--border);padding:12px 14px;font-size:13px;outline:none;transition:border .2s;background:#fff;}
.l-inp:focus{border-color:var(--dark)}
.l-btn{width:100%;background:var(--dark);color:#fff;border:none;padding:13px;font-size:11px;letter-spacing:2px;text-transform:uppercase;margin-top:8px;transition:background .2s;cursor:pointer;}
.l-btn:hover{background:var(--gold)}
.l-hint{font-size:11px;color:var(--light);text-align:center;margin-top:16px}
.alert{padding:10px 14px;font-size:11px;background:#fdf2f2;border:1px solid #f5b7b1;color:#e74c3c;margin-bottom:18px;list-style:none;}
</style>
</head>
<body>

<div class="login-box">
  <div class="login-logo">KAD<span>I</span>S</div>
  <div class="login-sub">Панель управления</div>
  
  @if($errors->any())
    <ul class="alert">
      @foreach($errors->all() as $error)
        <li>{{ $error }}</li>
      @endforeach
    </ul>
  @endif

  <form method="POST" action="{{ route('admin.login.post') }}">
    @csrf
    <div class="l-group">
      <label class="l-label">Email</label>
      <input class="l-inp" name="email" type="email" placeholder="admin@kadis.by" value="{{ old('email') }}" required autofocus>
    </div>
    <div class="l-group">
      <label class="l-label">Пароль</label>
      <input class="l-inp" name="password" type="password" placeholder="••••••" required>
    </div>
    <button type="submit" class="l-btn">Войти</button>
  </form>
  @if (config('app.env') === 'local')
    <div class="l-hint">Пароль по умолчанию: admin123</div>
  @endif
</div>

</body>
</html>
