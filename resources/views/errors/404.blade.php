@extends('layouts.app')

@section('title', '404 — Страница не найдена | KADIS')

@section('content')
<div style="padding-top: 160px; padding-bottom: 7rem; background: #FAF9F6; min-height: 75vh; display: flex; align-items: center; justify-content: center;">
    <div style="max-width: 560px; width: 100%; margin: 0 auto; padding: 0 1.5rem; text-align: center;">
        <div style="font-family: var(--serif); font-size: 6rem; font-weight: 300; line-height: 1; color: var(--champagne); margin-bottom: 1rem;">404</div>
        <h1 style="font-family: var(--serif); font-size: 2.2rem; font-weight: 300; color: var(--burgundy); margin-bottom: 1rem;">
            Страница не найдена
        </h1>
        <p style="font-size: 0.88rem; color: var(--text-muted); line-height: 1.7; margin-bottom: 2.5rem;">
            Возможно, страница была перемещена или удалена, либо в адресе допущена опечатка. Вы можете вернуться на главную или перейти в каталог косметики KADIS.
        </p>
        <div style="display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap;">
            <a href="{{ route('home') }}" class="btn-primary" style="display: inline-flex;">На главную</a>
            <a href="{{ route('catalog') }}" style="display: inline-flex; align-items: center; border: 0.5px solid var(--burgundy); color: var(--burgundy); font-size: 0.7rem; letter-spacing: 0.18em; text-transform: uppercase; padding: 0.95rem 2rem; text-decoration: none;">В каталог</a>
        </div>
    </div>
</div>
@endsection
