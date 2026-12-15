@extends('layouts.app')

@section('title', 'KADIS — Подарочные сертификаты')
@section('meta_description', 'Подарочные сертификаты KADIS — идеальный подарок для ваших близких. Возможность заказать электронный (PDF) или физический сертификат любого номинала с доставкой.')

@section('content')
<div class="page-shell">
    <div class="site-container" style="text-align: left;">
        <div class="breadcrumbs-bar">
            <a href="{{ route('home') }}">Главная</a>
            <span>/</span>
            <span class="current">Подарочные сертификаты</span>
        </div>

        <div class="section-header-center" style="margin-bottom: 3rem;">
            <p class="section-label">Идеальный подарок</p>
            <h1 class="section-title" style="font-size: clamp(1.7rem, 3vw, 2.35rem);">Подарочные сертификаты Kadis.by</h1>
            <p style="font-size: 0.88rem; color: var(--ink-muted); max-width: 580px; margin: 0.5rem auto 0; line-height: 1.65;">
                Подарите своим близким свободу выбора профессиональной косметики мировых брендов
            </p>
        </div>

        <div class="contacts-grid" style="align-items: center;">
            <!-- Left: Matte Obsidian-Bronze Live Card Preview -->
            <div style="display: flex; justify-content: center;">
                <div id="giftCardPreview" style="width: 100%; max-width: 440px; aspect-ratio: 1.58 / 1; background: linear-gradient(135deg, #251216 0%, #3B1D24 55%, #1A0D10 100%); border: 1px solid rgba(255,255,255,0.16); border-radius: 12px; padding: 2rem; position: relative; overflow: hidden; box-shadow: 0 18px 40px rgba(37,18,22,0.22); display: flex; flex-direction: column; justify-content: space-between; color: #FFFFFF;">
                    <div style="position: absolute; top: -60px; right: -60px; width: 220px; height: 220px; border-radius: 50%; border: 1px solid rgba(255,255,255,0.12); pointer-events: none;"></div>
                    <div style="position: absolute; bottom: -85px; right: -25px; width: 250px; height: 250px; border-radius: 50%; border: 1px solid rgba(255,255,255,0.08); pointer-events: none;"></div>
                    
                    <div style="display: flex; justify-content: space-between; align-items: center; z-index: 1;">
                        <div style="width: 34px; height: 34px; border-radius: 50%; border: 1px solid rgba(255,255,255,0.6); display: flex; align-items: center; justify-content: center; font-family: var(--serif); font-size: 1.1rem; font-style: italic;">k</div>
                        <div style="border: 1px solid rgba(232,213,218,0.45); padding: 0.28rem 0.75rem; border-radius: 999px; font-size: 0.58rem; letter-spacing: 0.16em; text-transform: uppercase; color: #E8D5DA; font-weight: 600;">
                            GIFT CARD
                        </div>
                    </div>

                    <div style="z-index: 1;">
                        <span style="font-size: 0.62rem; letter-spacing: 0.12em; text-transform: uppercase; color: rgba(255,255,255,0.55); display: block; margin-bottom: 0.25rem;">Подарочный сертификат</span>
                        <div id="previewValue" style="font-size: 2.15rem; font-weight: 500; color: #D4C2A6;">100 руб.</div>
                    </div>

                    <div style="display: flex; justify-content: space-between; align-items: flex-end; z-index: 1; border-top: 1px solid rgba(255,255,255,0.12); padding-top: 0.9rem;">
                        <div>
                            <span style="font-size: 0.58rem; letter-spacing: 0.1em; text-transform: uppercase; color: rgba(255,255,255,0.5); display: block; margin-bottom: 0.15rem;">Кому</span>
                            <div id="previewRecipient" style="font-size: 0.84rem; font-weight: 500;">Екатерина</div>
                        </div>
                        <div style="font-family: var(--serif); font-style: italic; font-size: 0.85rem; color: rgba(255,255,255,0.72);">
                            Kadis.by Cosmetics
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right: Order Form -->
            <div class="editorial-card" style="padding: 2.25rem;">
                <form id="giftCardForm" onsubmit="handleGiftCardSubmit(event)">
                    <div style="margin-bottom: 1.85rem;">
                        <h3 class="auth-form-label" style="margin-bottom: 0.8rem;">1. Выберите номинал</h3>
                        <div style="display: grid; grid-template-columns: repeat(5, 1fr); gap: 0.5rem;">
                            @foreach([50, 100, 150, 200, 300] as $val)
                                <button type="button" class="value-btn @if($val === 100) active @endif" data-value="{{ $val }}" onclick="selectValue({{ $val }}, this)" style="border: 1px solid var(--hairline-strong); background: #FFFFFF; padding: 0.72rem 0; font-family: var(--sans); font-size: 0.74rem; border-radius: 4px; font-weight: 500; color: var(--ink); cursor: pointer; transition: all 0.18s;">
                                    {{ $val }} руб.
                                </button>
                            @endforeach
                        </div>
                    </div>

                    <div style="margin-bottom: 1.85rem;">
                        <h3 class="auth-form-label" style="margin-bottom: 0.8rem;">2. Формат сертификата</h3>
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 0.85rem;">
                            <label id="formatCard-pdf" class="format-card active" style="border: 1px solid var(--accent); border-radius: 6px; padding: 1rem; cursor: pointer; display: flex; align-items: start; gap: 0.7rem; background: rgba(37,18,22,0.05);">
                                <input type="radio" name="format" value="pdf" checked onchange="selectFormat('pdf')" style="margin-top: 3px; accent-color: var(--accent);">
                                <div>
                                    <div style="font-size: 0.8rem; font-weight: 600; color: var(--ink); margin-bottom: 0.15rem;">Электронный (PDF)</div>
                                    <div style="font-size: 0.68rem; color: var(--ink-muted);">Мгновенно на e-mail</div>
                                </div>
                            </label>

                            <label id="formatCard-physical" class="format-card" style="border: 1px solid var(--hairline-strong); border-radius: 6px; padding: 1rem; cursor: pointer; display: flex; align-items: start; gap: 0.7rem; background: #FFFFFF;">
                                <input type="radio" name="format" value="physical" onchange="selectFormat('physical')" style="margin-top: 3px; accent-color: var(--accent);">
                                <div>
                                    <div style="font-size: 0.8rem; font-weight: 600; color: var(--ink); margin-bottom: 0.15rem;">Физическая карта</div>
                                    <div style="font-size: 0.68rem; color: var(--ink-muted);">В подарочном конверте</div>
                                </div>
                            </label>
                        </div>
                    </div>

                    <div class="auth-form-group">
                        <input type="text" id="recipientInput" name="recipient" placeholder="Имя получателя" oninput="updateRecipient(this.value)" class="auth-form-control">
                    </div>

                    <div class="auth-form-group" style="margin-bottom: 1.65rem;">
                        <textarea name="message" rows="3" placeholder="Ваше поздравление или пожелание" class="auth-form-control" style="resize: none;"></textarea>
                    </div>

                    <button type="submit" id="addGiftCardBtn" class="auth-form-btn">
                        Добавить в корзину
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<style>
.value-btn.active {
    border-color: var(--accent) !important;
    background: var(--accent) !important;
    color: #FFFFFF !important;
    font-weight: 600 !important;
}
.format-card.active {
    border-color: var(--accent) !important;
    background: rgba(37, 18, 22, 0.05) !important;
}
</style>

<script>
let selectedValue = 100;
let selectedFormat = 'pdf';

function selectValue(value, buttonEl) {
    selectedValue = value;
    document.querySelectorAll('.value-btn').forEach(btn => btn.classList.remove('active'));
    buttonEl.classList.add('active');
    document.getElementById('previewValue').textContent = value + ' руб.';
}

function selectFormat(format) {
    selectedFormat = format;
    document.querySelectorAll('.format-card').forEach(card => {
        card.classList.remove('active');
        card.style.borderColor = 'var(--hairline-strong)';
        card.style.background = '#FFFFFF';
    });
    const activeCard = document.getElementById('formatCard-' + format);
    activeCard.classList.add('active');
    activeCard.style.borderColor = 'var(--accent)';
    activeCard.style.background = 'rgba(37, 18, 22, 0.05)';
}

function updateRecipient(name) {
    const previewEl = document.getElementById('previewRecipient');
    previewEl.textContent = name.trim() === '' ? 'Екатерина' : name;
}

async function handleGiftCardSubmit(event) {
    event.preventDefault();
    const btn = document.getElementById('addGiftCardBtn');
    const origText = btn.textContent;
    btn.disabled = true;
    btn.textContent = 'Добавление...';

    const formData = new FormData(event.target);
    const recipient = formData.get('recipient') || '';
    const message = formData.get('message') || '';

    const res = await apiPost('/api/cart/add', {
        type: 'gift_card',
        value: selectedValue,
        format: selectedFormat,
        recipient: recipient,
        message: message,
        qty: 1
    });

    btn.disabled = false;
    btn.textContent = origText;

    if (res.success) {
        if (typeof window.loadCart === 'function') await window.loadCart();
        if (typeof window.toggleCart === 'function') window.toggleCart();
        window.showToast('Сертификат добавлен в корзину');
        document.getElementById('recipientInput').value = '';
        event.target.querySelector('textarea').value = '';
        updateRecipient('');
    } else {
        window.showToast(res.error || 'Не удалось добавить сертификат', 'error');
    }
}
</script>
@endsection
