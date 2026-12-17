<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>419 — Сессия истекла | KADIS</title>
    <style>
        body { margin: 0; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; background: #FAF9F6; color: #141413; display: flex; align-items: center; justify-content: center; min-height: 100vh; padding: 24px; box-sizing: border-box; }
        .box { max-width: 480px; width: 100%; background: #FFFFFF; border: 1px solid #E5E2DC; border-radius: 8px; padding: 40px 32px; text-align: center; }
        .logo { font-family: Georgia, serif; font-size: 26px; letter-spacing: 6px; color: #251216; margin-bottom: 20px; }
        .code { font-size: 52px; font-weight: 500; color: #251216; line-height: 1; margin-bottom: 12px; }
        h1 { font-size: 20px; font-weight: 500; margin: 0 0 12px; }
        p { font-size: 14px; color: #6E6B65; line-height: 1.6; margin: 0 0 24px; }
        a { display: inline-block; background: #251216; color: #FFFFFF; text-decoration: none; padding: 12px 24px; font-size: 12px; letter-spacing: 1.5px; text-transform: uppercase; border-radius: 4px; }
    </style>
</head>
<body>
    <div class="box">
        <div class="logo">KADIS</div>
        <div class="code">419</div>
        <h1>Страница устарела</h1>
        <p>Ваша сессия безопасности истекла из-за длительного бездействия. Пожалуйста, обновите страницу и повторите действие.</p>
        <a href="{{ url()->previous() ?: url('/') }}">Обновить страницу</a>
    </div>
</body>
</html>
