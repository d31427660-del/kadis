@extends('layouts.app')

@section('title', '404 — Страница не найдена | KADIS')

@section('content')
<div class="page-shell" style="display: flex; align-items: center; justify-content: center; min-height: 68vh;">
    <div style="max-width: 540px; width: 100%; margin: 0 auto; padding: 0 1.5rem; text-align: center;">
        <div style="font-size: 5rem; font-weight: 500; line-height: 1; color: var(--accent); margin-bottom: 1rem;">404</div>
        <h1 style="font-size: 1.75rem; font-weight: 500; color: var(--ink); margin-bottom: 0.85rem;">
            Страница не найдена
        </h1>
        <p style="font-size: 0.88rem; color: var(--ink-muted); line-height: 1.7; margin-bottom: 2.2rem;">
            Возможно, страница была перемещена или удалена, либо в адресе допущена опечатка. Вы можете вернуться на главную или перейти в каталог косметики KADIS.
        </p>
        <div style="display: flex; gap: 0.85rem; justify-content: center; flex-wrap: wrap;">
            <a href="{{ route('home') }}" class="btn-primary">На главную</a>
            <a href="{{ route('catalog') }}" class="btn-secondary-outline">В каталог</a>
        </div>
    </div>
</div>
@endsection
