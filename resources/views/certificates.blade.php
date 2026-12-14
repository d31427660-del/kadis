@extends('layouts.app')

@section('title', 'KADIS — Подарочные сертификаты')
@section('meta_description', 'Подарочные сертификаты KADIS — идеальный подарок для ваших близких. Возможность заказать электронный (PDF) или физический сертификат любого номинала с доставкой.')

@section('content')
<main style="padding-top: 150px; padding-bottom: 6rem; background: #FAF9F6; min-height: 100vh;">
    <div style="max-width: 1200px; margin: 0 auto; padding: 0 2rem; text-align: left;">
        
        <!-- Breadcrumbs -->
        <div style="display: flex; gap: 0.4rem; font-size: 0.76rem; font-family: var(--sans); letter-spacing: 0.05em; color: var(--text-muted); margin-bottom: 2.5rem;">
            <a href="{{ route('home') }}" style="color: var(--text-muted); text-decoration: none; transition: color 0.2s;" onmouseover="this.style.color='var(--burgundy)'" onmouseout="this.style.color='var(--text-muted)'">Главная</a>
            <span style="opacity: 0.5;">/</span>
            <span style="color: var(--burgundy); font-weight: 500;">Подарочные сертификаты</span>
        </div>

        <!-- Heading Section -->
        <div style="text-align: center; margin-bottom: 4rem;">
            <span style="font-family: var(--sans); font-size: 0.72rem; letter-spacing: 0.25em; text-transform: uppercase; color: var(--champagne); font-weight: 600; display: block; margin-bottom: 0.8rem;">Идеальный подарок</span>
            <h1 style="font-family: var(--serif); font-size: 3rem; font-weight: 300; color: var(--burgundy); margin: 0 0 1rem; line-height: 1.1;">
                Подарочные сертификаты <br>Kadis.by
            </h1>
            <p style="font-family: var(--sans); font-size: 0.88rem; color: var(--text-muted); max-width: 600px; margin: 0 auto; line-height: 1.6;">
                Подарите своим близким свободу выбора профессиональной косметики мировых брендов
            </p>
        </div>

        <!-- Interactive Grid -->
        <div style="display: grid; grid-template-columns: 1.1fr 1fr; gap: 5rem; align-items: center;">
            
            <!-- Left: Card Live Preview -->
            <div style="display: flex; justify-content: center; position: relative;">
                <div id="giftCardPreview" style="width: 100%; max-width: 440px; aspect-ratio: 1.58 / 1; background: #30161C; border-radius: 16px; padding: 2rem; position: relative; overflow: hidden; box-shadow: 0 20px 50px rgba(48,22,28,0.15); display: flex; flex-direction: column; justify-content: space-between; color: #fff; transition: all 0.3s ease;">
                    
                    <!-- Decorative Golden Curves -->
                    <div style="position: absolute; top: -50px; right: -50px; width: 220px; height: 220px; border-radius: 50%; border: 0.5px solid rgba(201,160,106,0.15); pointer-events: none;"></div>
                    <div style="position: absolute; bottom: -80px; right: -30px; width: 250px; height: 250px; border-radius: 50%; border: 0.5px solid rgba(201,160,106,0.15); pointer-events: none;"></div>
                    
                    <!-- Top Row -->
                    <div style="display: flex; justify-content: space-between; align-items: center; z-index: 1;">
                        <!-- Logo k -->
                        <div style="width: 32px; height: 32px; border-radius: 50%; border: 1px solid rgba(255,255,255,0.7); display: flex; align-items: center; justify-content: center; font-family: var(--serif); font-size: 1rem; font-style: italic; font-weight: 300;">
                            k
                        </div>
                        <!-- Pill GIFT CARD -->
                        <div style="border: 0.5px solid rgba(201,160,106,0.5); padding: 0.3rem 0.8rem; border-radius: 20px; font-family: var(--sans); font-size: 0.55rem; letter-spacing: 0.15em; text-transform: uppercase; color: var(--champagne); font-weight: 600;">
                            GIFT CARD
                        </div>
                    </div>

                    <!-- Middle Row: Value -->
                    <div style="z-index: 1;">
                        <span style="font-family: var(--sans); font-size: 0.6rem; letter-spacing: 0.1em; text-transform: uppercase; color: rgba(255,255,255,0.5); display: block; margin-bottom: 0.2rem;">Подарочный сертификат</span>
                        <div id="previewValue" style="font-family: var(--serif); font-size: 2.2rem; font-weight: 300; color: var(--champagne);">100 руб.</div>
                    </div>

                    <!-- Bottom Row: Recipient & Brand -->
                    <div style="display: flex; justify-content: space-between; align-items: flex-end; z-index: 1; border-top: 0.5px solid rgba(255,255,255,0.1); padding-top: 1rem;">
                        <div>
                            <span style="font-family: var(--sans); font-size: 0.55rem; letter-spacing: 0.1em; text-transform: uppercase; color: rgba(255,255,255,0.5); display: block; margin-bottom: 0.15rem;">Кому</span>
                            <div id="previewRecipient" style="font-family: var(--sans); font-size: 0.8rem; font-weight: 500;">Екатерина</div>
                        </div>
                        <div style="font-family: var(--serif); font-style: italic; font-size: 0.75rem; color: rgba(255,255,255,0.7); letter-spacing: 0.05em;">
                            Kadis.by Cosmetics
                        </div>
                    </div>

                </div>
            </div>

            <!-- Right: Order Form -->
            <div style="background: #fff; border: 0.5px solid rgba(168,130,62,0.15); border-radius: 12px; padding: 3rem; box-shadow: 0 10px 45px rgba(30,15,18,0.02);">
                <form id="giftCardForm" onsubmit="handleGiftCardSubmit(event)">
                    
                    <!-- 1. SELECT VALUE -->
                    <div style="margin-bottom: 2.5rem;">
                        <h3 style="font-family: var(--sans); font-size: 0.72rem; letter-spacing: 0.1em; text-transform: uppercase; color: var(--text-muted); margin: 0 0 1rem; font-weight: 600;">1. Выберите номинал</h3>
                        <div style="display: grid; grid-template-columns: repeat(5, 1fr); gap: 0.5rem;">
                            @foreach([50, 100, 150, 200, 300] as $val)
                                <button type="button" class="value-btn @if($val === 100) active @endif" data-value="{{ $val }}" onclick="selectValue({{ $val }}, this)" style="border: 0.5px solid rgba(168,130,62,0.25); background: #fff; padding: 0.8rem 0; font-family: var(--sans); font-size: 0.76rem; border-radius: 4px; font-weight: 500; color: var(--burgundy); cursor: pointer; transition: all 0.2s;">
                                    {{ $val }} руб.
                                </button>
                            @endforeach
                        </div>
                    </div>

                    <!-- 2. FORMAT -->
                    <div style="margin-bottom: 2.5rem;">
                        <h3 style="font-family: var(--sans); font-size: 0.72rem; letter-spacing: 0.1em; text-transform: uppercase; color: var(--text-muted); margin: 0 0 1rem; font-weight: 600;">2. Формат сертификата</h3>
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                            
                            <!-- PDF Card -->
                            <label id="formatCard-pdf" class="format-card active" style="border: 0.5px solid var(--burgundy); border-radius: 6px; padding: 1.2rem; cursor: pointer; display: flex; align-items: start; gap: 0.8rem; transition: border-color 0.2s; background: #fff;">
                                <input type="radio" name="format" value="pdf" checked onchange="selectFormat('pdf')" style="margin-top: 3px; accent-color: var(--burgundy);">
                                <div style="font-family: var(--sans);">
                                    <div style="font-size: 0.8rem; font-weight: 600; color: var(--burgundy); margin-bottom: 0.15rem;">Электронный (PDF)</div>
                                    <div style="font-size: 0.65rem; color: var(--text-muted);">Мгновенно на e-mail</div>
                                </div>
                            </label>

                            <!-- Physical Card -->
                            <label id="formatCard-physical" class="format-card" style="border: 0.5px solid rgba(168,130,62,0.25); border-radius: 6px; padding: 1.2rem; cursor: pointer; display: flex; align-items: start; gap: 0.8rem; transition: border-color 0.2s; background: #fff;">
                                <input type="radio" name="format" value="physical" onchange="selectFormat('physical')" style="margin-top: 3px; accent-color: var(--burgundy);">
                                <div style="font-family: var(--sans);">
                                    <div style="font-size: 0.8rem; font-weight: 600; color: var(--burgundy); margin-bottom: 0.15rem;">Физическая карта</div>
                                    <div style="font-size: 0.65rem; color: var(--text-muted);">В подарочном конверте</div>
                                </div>
                            </label>

                        </div>
                    </div>

                    <!-- RECIPIENT NAME -->
                    <div style="margin-bottom: 1.8rem;">
                        <input type="text" id="recipientInput" name="recipient" placeholder="Имя получателя" oninput="updateRecipient(this.value)" style="width: 100%; border: 0.5px solid rgba(168,130,62,0.3); background: #FAF9F6; padding: 0.9rem 1.2rem; border-radius: 4px; color: var(--burgundy); font-family: var(--sans); font-size: 0.88rem; outline: none; transition: border-color 0.2s;" onfocus="this.style.borderColor='var(--burgundy)'" onblur="this.style.borderColor='rgba(168,130,62,0.3)'">
                    </div>

                    <!-- GREETING -->
                    <div style="margin-bottom: 2.5rem;">
                        <textarea name="message" rows="3" placeholder="Ваше поздравление или пожелание" style="width: 100%; border: 0.5px solid rgba(168,130,62,0.3); background: #FAF9F6; padding: 0.9rem 1.2rem; border-radius: 4px; color: var(--burgundy); font-family: var(--sans); font-size: 0.88rem; outline: none; transition: border-color 0.2s; resize: none;" onfocus="this.style.borderColor='var(--burgundy)'" onblur="this.style.borderColor='rgba(168,130,62,0.3)'"></textarea>
                    </div>

                    <!-- SUBMIT BUTTON -->
                    <button type="submit" id="addGiftCardBtn" style="width: 100%; height: 50px; background: var(--burgundy); color: #fff; border: none; font-family: var(--sans); font-size: 0.8rem; font-weight: 600; letter-spacing: 0.15em; text-transform: uppercase; border-radius: 4px; cursor: pointer; display: flex; align-items: center; justify-content: center; transition: background 0.2s;" onmouseover="this.style.background='var(--champagne)';" onmouseout="this.style.background='var(--burgundy)';">
                        Добавить в корзину
                    </button>

                </form>
            </div>

        </div>

    </div>
</main>

<style>
/* CSS styles for active value buttons */
.value-btn.active {
    border-color: var(--burgundy) !important;
    border-width: 1.5px !important;
    background: rgba(48,22,28,0.02) !important;
    font-weight: 600 !important;
}
/* CSS styles for active format cards */
.format-card.active {
    border-color: var(--burgundy) !important;
    border-width: 1.5px !important;
    background: rgba(48,22,28,0.02) !important;
}
</style>

<script>
// State Management
let selectedValue = 100;
let selectedFormat = 'pdf';

function selectValue(value, buttonEl) {
    selectedValue = value;
    
    // Update active button styles
    document.querySelectorAll('.value-btn').forEach(btn => {
        btn.classList.remove('active');
    });
    buttonEl.classList.add('active');

    // Update live preview card
    document.getElementById('previewValue').textContent = value + ' руб.';
}

function selectFormat(format) {
    selectedFormat = format;

    // Update active cards styles
    document.querySelectorAll('.format-card').forEach(card => {
        card.classList.remove('active');
        card.style.borderColor = 'rgba(168,130,62,0.25)';
        card.style.borderWidth = '0.5px';
    });
    
    const activeCard = document.getElementById('formatCard-' + format);
    activeCard.classList.add('active');
    activeCard.style.borderColor = 'var(--burgundy)';
    activeCard.style.borderWidth = '1.5px';
}

function updateRecipient(name) {
    const previewEl = document.getElementById('previewRecipient');
    if (name.trim() === '') {
        previewEl.textContent = 'Екатерина';
    } else {
        previewEl.textContent = name;
    }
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
        // Update main cart data and sidebar
        if (typeof window.loadCart === 'function') {
            await window.loadCart();
        }
        if (typeof window.toggleCart === 'function') {
            window.toggleCart();
        }
        window.showToast('Сертификат добавлен в корзину');
        
        // Reset form inputs except selected state
        document.getElementById('recipientInput').value = '';
        event.target.querySelector('textarea').value = '';
        updateRecipient('');
    } else {
        window.showToast(res.error || 'Не удалось добавить сертификат', 'error');
    }
}
</script>
@endsection
