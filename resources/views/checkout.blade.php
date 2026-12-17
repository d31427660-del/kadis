@extends('layouts.app')

@section('title', 'KADIS — Оформление заказа')
@section('meta_description', 'Оформление заказа в интернет-магазине косметики KADIS. Укажите ваши контактные данные, выберите способ оплаты и доставки для быстрого получения товаров.')

@section('content')
<style>
@keyframes popSuccess {
    0% { transform: scale(0.95); opacity: 0; }
    50% { transform: scale(1.02); }
    100% { transform: scale(1); opacity: 1; }
}
@keyframes shakeError {
    0%, 100% { transform: translateX(0); }
    20%, 60% { transform: translateX(-6px); }
    40%, 80% { transform: translateX(6px); }
}
.promo-success-anim { animation: popSuccess 0.45s cubic-bezier(0.16, 1, 0.3, 1) forwards; }
.promo-error-anim { animation: shakeError 0.4s cubic-bezier(0.16, 1, 0.3, 1) forwards; }
.discount-flash { animation: popSuccess 0.5s cubic-bezier(0.16, 1, 0.3, 1) forwards; background-color: rgba(53, 104, 53, 0.08); }
.checkout-card {
    background: #FFFFFF;
    border: 1px solid var(--hairline);
    border-radius: 6px;
    padding: 2rem;
    margin-bottom: 1.5rem;
}
.checkout-card-title {
    font-size: 1.05rem;
    font-weight: 500;
    color: var(--ink);
    margin: 0 0 1.35rem;
    border-bottom: 1px solid var(--hairline);
    padding-bottom: 0.65rem;
}
.checkout-option-tile {
    border: 1px solid var(--hairline-strong);
    border-radius: 6px;
    padding: 1rem 0.65rem;
    text-align: center;
    cursor: pointer;
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 0.45rem;
    transition: border-color 0.2s ease, background 0.2s ease;
    background: #FFFFFF;
}
</style>

<div class="page-shell">
    <div id="checkoutContent" class="site-container" style="text-align: left;">
        <!-- BREADCRUMBS -->
        <div class="breadcrumbs-bar">
            <a href="{{ route('home') }}">Главная</a>
            <span>/</span>
            <a href="{{ route('catalog') }}">Каталог</a>
            <span>/</span>
            <span class="current">Оформление заказа</span>
        </div>

        <h1 style="font-size: clamp(1.6rem, 2.5vw, 2.1rem); font-weight: 500; color: var(--ink); margin: 0 0 2rem; line-height: 1.2;">Оформление заказа</h1>

        <form onsubmit="handleCheckoutPageSubmit(event)">
            <div id="checkoutMainGrid" class="checkout-main-grid" style="display: grid; grid-template-columns: 1.25fr 0.95fr; gap: 3rem; align-items: start;">
                <!-- LEFT: CHECKOUT FORM -->
                <div style="min-width: 0;">
                    <div id="checkout-page-error" style="display: none; background: rgba(158,63,71,0.06); border: 1px solid var(--danger); color: var(--danger); font-size: 0.8rem; padding: 0.85rem 1rem; border-radius: 4px; margin-bottom: 1.5rem; line-height: 1.45;"></div>

                    <!-- Section 1: Customer Info -->
                    <div class="checkout-card">
                        <h3 class="checkout-card-title">1. Личные данные</h3>
                        <div class="checkout-form-row" style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1rem;">
                            <div>
                                <label class="auth-form-label">ФИО / Имя</label>
                                <input type="text" name="customer_name" value="{{ $currentUser ? $currentUser->name : '' }}" required class="auth-form-control">
                            </div>
                            <div>
                                <label class="auth-form-label">Телефон</label>
                                <input type="tel" name="customer_phone" value="{{ $currentUser ? $currentUser->phone : '' }}" required pattern="^\+?[0-9\s\-\(\)]{7,20}$" title="Введите корректный номер телефона, например +375 (29) 123-45-67" placeholder="+375 (XX) XXX-XX-XX" class="auth-form-control">
                            </div>
                        </div>
                        <div>
                            <label class="auth-form-label">Email</label>
                            <input type="email" name="customer_email" value="{{ $currentUser ? $currentUser->email : '' }}" required class="auth-form-control">
                        </div>
                    </div>

                    <!-- Section 2: Delivery method -->
                    <div class="checkout-card">
                        <h3 class="checkout-card-title">2. Способ доставки</h3>
                        
                        <div class="checkout-options-grid checkout-options-grid--4" style="margin-bottom: 1.35rem;">
                            <label class="checkout-option-tile" id="deliv-opt-pickup">
                                <input type="radio" name="delivery_method" value="pickup" checked onchange="toggleDeliveryFields('pickup')" style="accent-color: var(--accent);">
                                <span style="font-size: 0.74rem; font-weight: 600; text-transform: uppercase; color: var(--ink);">Самовывоз</span>
                                <span style="font-size: 0.68rem; color: var(--ink-muted);">Бесплатно (Минск)</span>
                            </label>
                            <label class="checkout-option-tile" id="deliv-opt-courier">
                                <input type="radio" name="delivery_method" value="courier" onchange="toggleDeliveryFields('courier')" style="accent-color: var(--accent);">
                                <span style="font-size: 0.74rem; font-weight: 600; text-transform: uppercase; color: var(--ink);">Курьером</span>
                                <span style="font-size: 0.68rem; color: var(--ink-muted);">7 р. (от 100 р. бесплатно)</span>
                            </label>
                            <label class="checkout-option-tile" id="deliv-opt-belpost">
                                <input type="radio" name="delivery_method" value="belpost" onchange="toggleDeliveryFields('belpost')" style="accent-color: var(--accent);">
                                <span style="font-size: 0.74rem; font-weight: 600; text-transform: uppercase; color: var(--ink);">Белпочта</span>
                                <span style="font-size: 0.68rem; color: var(--ink-muted);">6 р. (от 100 р. бесплатно)</span>
                            </label>
                            <label class="checkout-option-tile" id="deliv-opt-europost">
                                <input type="radio" name="delivery_method" value="europost" onchange="toggleDeliveryFields('europost')" style="accent-color: var(--accent);">
                                <span style="font-size: 0.74rem; font-weight: 600; text-transform: uppercase; color: var(--ink);">Европочта</span>
                                <span style="font-size: 0.68rem; color: var(--ink-muted);">5 р. (от 100 р. бесплатно)</span>
                            </label>
                        </div>

                        <!-- 1. Pickup -->
                        <div id="deliveryPickupBlock" style="display: block; background: var(--bg-subtle); border: 1px solid var(--hairline); padding: 1.2rem; border-radius: 4px; font-size: 0.8rem; color: var(--ink-soft); line-height: 1.6;">
                            <strong>Пункт самовывоза:</strong> г. Минск, ул. Лобанка, 81.<br>
                            Заказ можно забрать в заранее согласованное время.
                        </div>

                        <!-- 2. Courier -->
                        <div id="deliveryCourierBlock" style="display: none;">
                            <div class="checkout-form-row" style="display: grid; grid-template-columns: 2fr 1fr; gap: 1rem; margin-bottom: 1rem;">
                                <div>
                                    <label class="auth-form-label">Город *</label>
                                    <input type="text" name="city" id="checkoutCityInput" placeholder="Минск" class="auth-form-control">
                                </div>
                                <div>
                                    <label class="auth-form-label">Индекс</label>
                                    <input type="text" name="zip" id="checkoutZipInput" placeholder="220000" class="auth-form-control">
                                </div>
                            </div>
                            <div>
                                <label class="auth-form-label">Адрес доставки (Улица, дом, квартира) *</label>
                                <input type="text" name="address" id="checkoutAddressInput" placeholder="ул. Независимости, д. 10, кв. 15" class="auth-form-control">
                            </div>
                        </div>

                        <!-- 3. Belpost -->
                        <div id="deliveryBelpostBlock" style="display: none;">
                            <div class="checkout-form-row" style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 1rem; margin-bottom: 1rem;">
                                <div>
                                    <label class="auth-form-label">Фамилия *</label>
                                    <input type="text" name="bp_surname" id="bp_surname" placeholder="Иванов" class="auth-form-control">
                                </div>
                                <div>
                                    <label class="auth-form-label">Имя *</label>
                                    <input type="text" name="bp_firstname" id="bp_firstname" placeholder="Иван" class="auth-form-control">
                                </div>
                                <div>
                                    <label class="auth-form-label">Отчество *</label>
                                    <input type="text" name="bp_patronymic" id="bp_patronymic" placeholder="Иванович" class="auth-form-control">
                                </div>
                            </div>
                            <div class="checkout-form-row" style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 1rem; margin-bottom: 1rem;">
                                <div>
                                    <label class="auth-form-label">Область *</label>
                                    <input type="text" name="bp_region" id="bp_region" placeholder="Минская область" class="auth-form-control">
                                </div>
                                <div>
                                    <label class="auth-form-label">Город *</label>
                                    <input type="text" name="bp_city" id="bp_city" placeholder="Минск" class="auth-form-control">
                                </div>
                                <div>
                                    <label class="auth-form-label">Индекс *</label>
                                    <input type="text" name="bp_index" id="bp_index" placeholder="220000" class="auth-form-control">
                                </div>
                            </div>
                            <div class="checkout-form-row" style="display: grid; grid-template-columns: 2fr 1fr 1fr; gap: 1rem; margin-bottom: 1rem;">
                                <div>
                                    <label class="auth-form-label">Улица *</label>
                                    <input type="text" name="bp_street" id="bp_street" placeholder="пр-т Независимости" class="auth-form-control">
                                </div>
                                <div>
                                    <label class="auth-form-label">Дом *</label>
                                    <input type="text" name="bp_house" id="bp_house" placeholder="45" class="auth-form-control">
                                </div>
                                <div>
                                    <label class="auth-form-label">Квартира</label>
                                    <input type="text" name="bp_apt" id="bp_apt" placeholder="12" class="auth-form-control">
                                    <label style="display: flex; align-items: center; gap: 5px; margin-top: 5px; font-size: 0.68rem; color: var(--ink-muted); cursor: pointer;">
                                        <input type="checkbox" id="bp_private_house" onchange="document.getElementById('bp_apt').disabled = this.checked; if(this.checked) document.getElementById('bp_apt').value='';" style="accent-color: var(--accent);"> Частный дом
                                    </label>
                                </div>
                            </div>
                            <div>
                                <label class="auth-form-label">Номер телефона *</label>
                                <input type="text" name="bp_phone" id="bp_phone" placeholder="+375 (XX) XXX-XX-XX" class="auth-form-control">
                            </div>
                        </div>

                        <!-- 4. Europost -->
                        <div id="deliveryEuropostBlock" style="display: none;">
                            <div class="checkout-form-row" style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 1rem; margin-bottom: 1rem;">
                                <div>
                                    <label class="auth-form-label">Фамилия *</label>
                                    <input type="text" name="ep_surname" id="ep_surname" placeholder="Иванов" class="auth-form-control">
                                </div>
                                <div>
                                    <label class="auth-form-label">Имя *</label>
                                    <input type="text" name="ep_firstname" id="ep_firstname" placeholder="Иван" class="auth-form-control">
                                </div>
                            </div>
                            <div style="margin-bottom: 1rem;">
                                <label class="auth-form-label">Номер телефона *</label>
                                <input type="text" name="ep_phone" id="ep_phone" placeholder="+375 (XX) XXX-XX-XX" class="auth-form-control">
                            </div>
                            <div>
                                <label class="auth-form-label">Отделение Европочты (номер / адрес) *</label>
                                <input type="text" name="ep_department" id="ep_department" placeholder="Отделение №123 (г. Минск, ул. Гагарина, 5)" class="auth-form-control">
                            </div>
                        </div>
                    </div>

                    <!-- Section 3: Payment method & comment -->
                    <div class="checkout-card" style="margin-bottom: 0;">
                        <h3 class="checkout-card-title">3. Способ оплаты</h3>
                        
                        <div class="checkout-options-grid checkout-options-grid--3" style="margin-bottom: 1.35rem;">
                            <label class="checkout-option-tile" id="pay-opt-card">
                                <input type="radio" name="payment_method" value="card" checked onchange="updatePaymentCardStyles('card')" style="accent-color: var(--accent);">
                                <span id="pay-opt-card-title" style="font-size: 0.74rem; font-weight: 600; text-transform: uppercase; color: var(--ink);">Картой курьеру</span>
                                <span id="pay-opt-card-sub" style="font-size: 0.68rem; color: var(--ink-muted);">Или в пункте выдачи</span>
                            </label>
                            <label class="checkout-option-tile" id="pay-opt-cash">
                                <input type="radio" name="payment_method" value="cash" onchange="updatePaymentCardStyles('cash')" style="accent-color: var(--accent);">
                                <span id="pay-opt-cash-title" style="font-size: 0.74rem; font-weight: 600; text-transform: uppercase; color: var(--ink);">При получении</span>
                                <span id="pay-opt-cash-sub" style="font-size: 0.68rem; color: var(--ink-muted);">Наличными или курьеру</span>
                            </label>
                            <label class="checkout-option-tile" id="pay-opt-erip">
                                <input type="radio" name="payment_method" value="erip" onchange="updatePaymentCardStyles('erip')" style="accent-color: var(--accent);">
                                <span id="pay-opt-erip-title" style="font-size: 0.74rem; font-weight: 600; text-transform: uppercase; color: var(--ink);">ЕРИП</span>
                                <span id="pay-opt-erip-sub" style="font-size: 0.68rem; color: var(--ink-muted);">Через интернет-банкинг</span>
                            </label>
                        </div>
                        <div>
                            <label class="auth-form-label">Комментарий к заказу</label>
                            <textarea name="comment" rows="3" placeholder="Особые пожелания к заказу, например, удобное время доставки курьером." class="auth-form-control" style="resize: none;"></textarea>
                        </div>
                    </div>
                </div>

                <!-- RIGHT: ORDER SUMMARY -->
                <div class="checkout-summary-col" style="position: sticky; top: 126px; min-width: 0;">
                    <div class="checkout-card" style="background: var(--bg-subtle); margin-bottom: 1.25rem;">
                        <h3 class="checkout-card-title">Ваш заказ</h3>

                        <div id="checkoutPageItems" style="display: flex; flex-direction: column; gap: 1rem; max-height: 340px; overflow-y: auto; padding-right: 0.25rem; margin-bottom: 1.25rem;"></div>

                        <!-- Promo code block -->
                        <div class="checkout-promo-row" style="border-top: 1px solid var(--hairline); padding: 1.25rem 0 0.9rem; display: flex; gap: 0.65rem; align-items: center;">
                            <input type="text" id="checkoutPromoInput" placeholder="Промокод" class="auth-form-control" style="background: #FFFFFF; text-transform: uppercase; padding: 0.58rem 0.85rem; min-width: 0;">
                            <button type="button" id="checkoutPromoBtn" onclick="handleCheckoutPagePromoAction()" class="btn-primary" style="height: 39px; padding: 0 1.15rem; font-size: 0.7rem; flex-shrink: 0;">Применить</button>
                        </div>
                        <div id="checkoutPromoMessage" style="font-size: 0.76rem; margin-bottom: 0.85rem; display: none;"></div>

                        <!-- Loyalty Points block -->
                        @if($currentUser)
                        <div id="checkoutPointsBlock" style="border-top: 1px solid var(--hairline); padding: 1.15rem 0;">
                            <label style="display: flex; align-items: center; justify-content: space-between; background: #FFFFFF; border: 1px solid var(--hairline-strong); padding: 0.85rem 1rem; border-radius: 4px; cursor: pointer; width: 100%;">
                                <div style="display: flex; flex-direction: column; gap: 0.2rem;">
                                    <span style="font-size: 0.8rem; font-weight: 600; color: var(--ink);">Использовать бонусные баллы</span>
                                    <span style="font-size: 0.74rem; color: var(--ink-muted);">
                                        Ваш баланс: <strong id="checkoutPointsBalance">{{ $currentUser->loyalty_points }} б.</strong>
                                        <span id="checkoutPointsSpendableSpan" style="display: none;"> (Списание: −<strong id="checkoutPointsSpendable">0</strong> р.)</span>
                                    </span>
                                </div>
                                <input type="checkbox" id="checkoutPointsToggle" onchange="handleCheckoutPagePointsToggle(this)" style="width: 18px; height: 18px; accent-color: var(--accent); cursor: pointer;">
                            </label>
                            <div id="checkoutPointsMessage" style="font-size: 0.74rem; margin-top: 0.5rem; display: none;"></div>
                        </div>
                        @endif

                        <!-- Totals list -->
                        <div style="border-top: 1px solid var(--hairline); padding-top: 1.25rem; display: flex; flex-direction: column; gap: 0.65rem; font-size: 0.84rem; color: var(--ink-muted);">
                            <div style="display: flex; justify-content: space-between;">
                                <span>Подытог</span>
                                <span id="checkoutSubtotal" style="color: var(--ink); font-weight: 500;">0,00 р.</span>
                            </div>
                            <div id="checkoutDiscountRow" style="display: none; justify-content: space-between; color: var(--success);">
                                <span>Скидка (промокод)</span>
                                <span id="checkoutDiscount">0,00 р.</span>
                            </div>
                            <div id="checkoutPointsRow" style="display: none; justify-content: space-between; color: var(--success);">
                                <span>Оплата бонусами</span>
                                <span id="checkoutPointsDiscount">0,00 р.</span>
                            </div>
                            <div style="display: flex; justify-content: space-between;">
                                <span>Доставка</span>
                                <span id="checkoutShipping" style="color: var(--ink); font-weight: 500;">0,00 р.</span>
                            </div>
                            <div style="display: flex; justify-content: space-between; border-top: 1px solid var(--hairline); padding-top: 1rem; font-size: 1.15rem; font-weight: 600; color: var(--ink);">
                                <span>Итого</span>
                                <span id="checkoutTotal">0,00 р.</span>
                            </div>
                        </div>
                    </div>

                    <button type="submit" id="checkoutPageSubmitBtn" class="btn-primary" style="width: 100%; height: 50px;">
                        Подтвердить и оплатить заказ
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    loadCheckoutCart();
    
    const mainNameInput = document.querySelector('input[name="customer_name"]');
    const mainPhoneInput = document.querySelector('input[name="customer_phone"]');

    function syncFields() {
        const selectedMethodEl = document.querySelector('input[name="delivery_method"]:checked');
        if (selectedMethodEl) {
            autoFillParsedFields(selectedMethodEl.value);
        }
    }

    if (mainNameInput) mainNameInput.addEventListener('input', syncFields);
    if (mainPhoneInput) mainPhoneInput.addEventListener('input', syncFields);

    toggleDeliveryFields('pickup');
    updatePaymentCardStyles('card');
});

function updateDeliveryCardStyles(method) {
    const methods = ['pickup', 'courier', 'belpost', 'europost'];
    methods.forEach(m => {
        const el = document.getElementById('deliv-opt-' + m);
        if (el) {
            if (m === method) {
                el.style.borderColor = 'var(--accent)';
                el.style.background = 'rgba(37, 18, 22, 0.05)';
            } else {
                el.style.borderColor = 'var(--hairline-strong)';
                el.style.background = '#FFFFFF';
            }
        }
    });
}

function updatePaymentCardStyles(method) {
    const methods = ['card', 'cash', 'erip'];
    methods.forEach(m => {
        const el = document.getElementById('pay-opt-' + m);
        if (el) {
            if (m === method) {
                el.style.borderColor = 'var(--accent)';
                el.style.background = 'rgba(37, 18, 22, 0.05)';
            } else {
                el.style.borderColor = 'var(--hairline-strong)';
                el.style.background = '#FFFFFF';
            }
        }
    });
}

function autoFillParsedFields(method) {
    const mainNameEl = document.querySelector('input[name="customer_name"]');
    const mainPhoneEl = document.querySelector('input[name="customer_phone"]');
    if (!mainNameEl || !mainPhoneEl) return;

    const fullNameVal = mainNameEl.value.trim();
    const phoneVal = mainPhoneEl.value.trim();
    
    const parts = fullNameVal.split(/\s+/);
    let surname = '', firstname = '', patronymic = '';

    if (parts.length >= 3) {
        surname = parts[0]; firstname = parts[1]; patronymic = parts.slice(2).join(' ');
    } else if (parts.length === 2) {
        surname = parts[0]; firstname = parts[1];
    } else if (parts.length === 1) {
        firstname = parts[0];
    }

    if (method === 'belpost') {
        const bpS = document.getElementById('bp_surname');
        const bpF = document.getElementById('bp_firstname');
        const bpP = document.getElementById('bp_patronymic');
        const bpPh = document.getElementById('bp_phone');
        if (bpS) bpS.value = surname;
        if (bpF) bpF.value = firstname;
        if (bpP) bpP.value = patronymic;
        if (bpPh) bpPh.value = phoneVal;
    } else if (method === 'europost') {
        const epS = document.getElementById('ep_surname');
        const epF = document.getElementById('ep_firstname');
        const epPh = document.getElementById('ep_phone');
        if (epS) epS.value = surname;
        if (epF) epF.value = firstname;
        if (epPh) epPh.value = phoneVal;
    }
}

function toggleDeliveryFields(method) {
    updateDeliveryCardStyles(method);
    
    const blocks = {
        'pickup': document.getElementById('deliveryPickupBlock'),
        'courier': document.getElementById('deliveryCourierBlock'),
        'belpost': document.getElementById('deliveryBelpostBlock'),
        'europost': document.getElementById('deliveryEuropostBlock')
    };

    for (const key in blocks) {
        if (blocks[key]) {
            blocks[key].style.display = (key === method) ? 'block' : 'none';
        }
    }

    const payOptCard = document.getElementById('pay-opt-card');
    const cardTitle = document.getElementById('pay-opt-card-title');
    const cardSub = document.getElementById('pay-opt-card-sub');
    const cashTitle = document.getElementById('pay-opt-cash-title');
    const cashSub = document.getElementById('pay-opt-cash-sub');

    if (method === 'belpost' || method === 'europost') {
        if (payOptCard) payOptCard.style.display = 'none';
        if (cashTitle) cashTitle.textContent = 'Наложенным платежом';
        if (cashSub) cashSub.textContent = 'Оплата при получении в отделении';

        const activePayRadio = document.querySelector('input[name="payment_method"]:checked');
        if (activePayRadio && activePayRadio.value === 'card') {
            const eripRadio = document.querySelector('input[name="payment_method"][value="erip"]');
            if (eripRadio) {
                eripRadio.checked = true;
                updatePaymentCardStyles('erip');
            }
        }
    } else {
        if (payOptCard) payOptCard.style.display = 'flex';
        if (method === 'pickup') {
            if (cardTitle) cardTitle.textContent = 'Картой при получении';
            if (cardSub) cardSub.textContent = 'В пункте самовывоза';
            if (cashTitle) cashTitle.textContent = 'Наличными';
            if (cashSub) cashSub.textContent = 'В пункте самовывоза';
        } else {
            if (cardTitle) cardTitle.textContent = 'Картой курьеру';
            if (cardSub) cardSub.textContent = 'Через терминал';
            if (cashTitle) cashTitle.textContent = 'Наличными курьеру';
            if (cashSub) cashSub.textContent = 'Лично при получении';
        }
    }

    const cityInput = document.getElementById('checkoutCityInput');
    const addressInput = document.getElementById('checkoutAddressInput');
    if (cityInput && addressInput) {
        if (method === 'courier') {
            cityInput.setAttribute('required', 'required');
            addressInput.setAttribute('required', 'required');
        } else {
            cityInput.removeAttribute('required');
            addressInput.removeAttribute('required');
        }
    }

    const bpFields = ['bp_surname', 'bp_firstname', 'bp_patronymic', 'bp_region', 'bp_city', 'bp_index', 'bp_street', 'bp_house', 'bp_phone'];
    bpFields.forEach(id => {
        const input = document.getElementById(id);
        if (input) {
            if (method === 'belpost') input.setAttribute('required', 'required');
            else input.removeAttribute('required');
        }
    });

    const epFields = ['ep_surname', 'ep_firstname', 'ep_phone', 'ep_department'];
    epFields.forEach(id => {
        const input = document.getElementById(id);
        if (input) {
            if (method === 'europost') input.setAttribute('required', 'required');
            else input.removeAttribute('required');
        }
    });

    autoFillParsedFields(method);
    recalculateTotals();
}

async function loadCheckoutCart() {
    const data = await apiGet('/api/cart');
    if (data.success) {
        renderCheckoutCart(data);
    }
}

function renderCheckoutCart(data) {
    const itemsContainer = document.getElementById('checkoutPageItems');
    if (!itemsContainer) return;

    window.cartSubtotal = (data.totals && typeof data.totals.subtotal === 'number') ? data.totals.subtotal : 0;
    window.cartDiscount = (data.totals && typeof data.totals.discount === 'number') ? data.totals.discount : 0;
    window.cartPointsDiscount = (data.totals && typeof data.totals.points_applied === 'number') ? data.totals.points_applied : 0;

    if (data.items.length === 0) {
        itemsContainer.innerHTML = `
            <div style="padding: 2rem 0; text-align: center; font-size: 0.82rem; color: var(--ink-muted);">
                Ваша корзина пуста.<br>Для оформления добавьте товары.
            </div>
        `;
        document.getElementById('checkoutPageSubmitBtn').disabled = true;
        document.getElementById('checkoutPageSubmitBtn').style.opacity = 0.5;
        document.getElementById('checkoutPageSubmitBtn').style.cursor = 'not-allowed';

        const subtotalEl = document.getElementById('checkoutSubtotal');
        if (subtotalEl) subtotalEl.textContent = '0,00 р.';
        recalculateTotals();
        return;
    }

    document.getElementById('checkoutPageSubmitBtn').disabled = false;
    document.getElementById('checkoutPageSubmitBtn').style.opacity = 1;
    document.getElementById('checkoutPageSubmitBtn').style.cursor = 'pointer';

    itemsContainer.innerHTML = data.items.map(item => {
        const name = item.name;
        const brand = item.brand || '';
        return `
            <div style="display: flex; justify-content: space-between; align-items: center; font-size: 0.8rem; border-bottom: 1px solid var(--hairline); padding-bottom: 0.85rem;">
                <div style="display: flex; gap: 0.8rem; align-items: center; text-align: left; min-width: 0;">
                    <div style="width: 44px; height: 44px; background: var(--bg-media); display: flex; align-items: center; justify-content: center; overflow: hidden; flex-shrink: 0; padding: 4px;">
                        ${item.image ? `<img src="${item.image}" alt="${name}" style="max-width: 100%; max-height: 100%; object-fit: contain; mix-blend-mode: multiply;">` : `
                        <svg viewBox="0 0 70 80" width="22" fill="none"><rect x="14" y="10" width="42" height="60" rx="4" fill="#E6E2D8" stroke="#251216" stroke-width="1.2"/></svg>`}
                    </div>
                    <div style="min-width: 0;">
                        <div style="font-size: 0.64rem; color: var(--accent); text-transform: uppercase; letter-spacing: 0.1em;">${brand}</div>
                        <div style="font-weight: 500; color: var(--ink); max-width: 200px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">${name}</div>
                    </div>
                </div>
                <div style="text-align: right; flex-shrink: 0;">
                    <div style="color: var(--ink); font-weight: 500;">${(item.price * item.qty).toFixed(2).replace('.', ',')} р.</div>
                    <div style="font-size: 0.72rem; color: var(--ink-muted);">${item.qty} шт</div>
                </div>
            </div>
        `;
    }).join('');

    window.cartSubtotal = data.totals.subtotal;
    window.cartDiscount = data.totals.discount;
    window.cartPointsDiscount = data.totals.points_applied || 0;

    document.getElementById('checkoutSubtotal').textContent = data.totals.subtotal.toFixed(2).replace('.', ',') + ' р.';
    
    const discountRow = document.getElementById('checkoutDiscountRow');
    if (data.totals.discount > 0) {
        discountRow.style.display = 'flex';
        document.getElementById('checkoutDiscount').textContent = '−' + data.totals.discount.toFixed(2).replace('.', ',') + ' р.';
    } else {
        discountRow.style.display = 'none';
    }

    const pointsRow = document.getElementById('checkoutPointsRow');
    const pointsDiscountEl = document.getElementById('checkoutPointsDiscount');
    if (pointsRow && pointsDiscountEl) {
        if (data.totals.points_applied > 0) {
            pointsRow.style.display = 'flex';
            pointsDiscountEl.textContent = '−' + data.totals.points_applied.toFixed(2).replace('.', ',') + ' р.';
        } else {
            pointsRow.style.display = 'none';
        }
    }

    const pointsBalanceEl = document.getElementById('checkoutPointsBalance');
    const pointsSpendableSpan = document.getElementById('checkoutPointsSpendableSpan');
    const pointsSpendableEl = document.getElementById('checkoutPointsSpendable');
    const pointsToggle = document.getElementById('checkoutPointsToggle');

    if (pointsBalanceEl) {
        pointsBalanceEl.textContent = data.totals.user_points + ' б.';
        if (data.totals.max_points_spendable > 0) {
            pointsSpendableSpan.style.display = 'inline';
            pointsSpendableEl.textContent = data.totals.max_points_spendable;
        } else {
            pointsSpendableSpan.style.display = 'none';
        }
        if (pointsToggle) {
            pointsToggle.checked = data.totals.use_points;
        }
    }

    const promoInput = document.getElementById('checkoutPromoInput');
    const promoBtn = document.getElementById('checkoutPromoBtn');
    const promoMsgEl = document.getElementById('checkoutPromoMessage');

    if (data.totals.promo) {
        if (promoInput) {
            promoInput.value = data.totals.promo.code;
            promoInput.disabled = true;
            promoInput.style.borderColor = 'var(--success)';
        }
        if (promoBtn) {
            promoBtn.textContent = 'Удалить';
            promoBtn.style.background = 'var(--danger)';
            promoBtn.style.borderColor = 'var(--danger)';
        }
        if (promoMsgEl) {
            promoMsgEl.textContent = 'Применён промокод: ' + data.totals.promo.code;
            promoMsgEl.style.color = 'var(--success)';
            promoMsgEl.style.display = 'block';
        }
    } else {
        if (promoInput) {
            if (promoInput.disabled) promoInput.value = '';
            promoInput.disabled = false;
            promoInput.style.borderColor = 'var(--hairline-strong)';
        }
        if (promoBtn) {
            promoBtn.textContent = 'Применить';
            promoBtn.style.background = 'var(--accent)';
            promoBtn.style.borderColor = 'var(--accent)';
        }
        if (promoMsgEl) {
            promoMsgEl.style.display = 'none';
        }
    }

    recalculateTotals();
}

function recalculateTotals() {
    const subtotal = Number(window.cartSubtotal) || 0;
    const selectedDeliveryEl = document.querySelector('input[name="delivery_method"]:checked');
    const selectedDelivery = selectedDeliveryEl ? selectedDeliveryEl.value : 'pickup';

    let shipping = 0;
    if (subtotal === 0 || selectedDelivery === 'pickup' || subtotal >= 100) {
        shipping = 0;
    } else if (selectedDelivery === 'courier') {
        shipping = 7;
    } else if (selectedDelivery === 'belpost') {
        shipping = 6;
    } else if (selectedDelivery === 'europost') {
        shipping = 5;
    } else {
        shipping = 7;
    }

    const discount = Number(window.cartDiscount) || 0;
    const pointsDiscount = Number(window.cartPointsDiscount) || 0;
    const finalTotal = Math.max(0, subtotal + shipping - discount - pointsDiscount);

    const shippingEl = document.getElementById('checkoutShipping');
    const totalEl = document.getElementById('checkoutTotal');

    if (shippingEl) shippingEl.textContent = shipping > 0 ? shipping.toFixed(2).replace('.', ',') + ' р.' : '0,00 р. (Бесплатно)';
    if (totalEl) totalEl.textContent = finalTotal.toFixed(2).replace('.', ',') + ' р.';
}

async function handleCheckoutPagePointsToggle(checkbox) {
    const msgEl = document.getElementById('checkoutPointsMessage');
    if (msgEl) msgEl.style.display = 'none';

    if (checkbox.checked) {
        const res = await apiPost('/api/cart/points');
        if (res.success) {
            if (msgEl) {
                msgEl.textContent = res.message || 'Бонусы применены';
                msgEl.style.color = 'var(--success)';
                msgEl.style.display = 'block';
            }
            await loadCheckoutCart();
            if (typeof window.loadCart === 'function') window.loadCart();
        } else {
            checkbox.checked = false;
            if (msgEl) {
                msgEl.textContent = res.error || 'Не удалось применить бонусы';
                msgEl.style.color = 'var(--danger)';
                msgEl.style.display = 'block';
            }
        }
    } else {
        const res = await apiPost('/api/cart/points/remove');
        if (res.success) {
            if (msgEl) {
                msgEl.textContent = res.message || 'Списание бонусов отменено';
                msgEl.style.color = 'var(--ink-muted)';
                msgEl.style.display = 'block';
            }
            await loadCheckoutCart();
            if (typeof window.loadCart === 'function') window.loadCart();
        }
    }
}

async function handleCheckoutPagePromoAction() {
    const promoBtn = document.getElementById('checkoutPromoBtn');
    if (promoBtn && promoBtn.textContent === 'Удалить') {
        await handleCheckoutPagePromoRemove();
    } else {
        await handleCheckoutPagePromoApply();
    }
}

async function handleCheckoutPagePromoRemove() {
    const res = await apiPost('/api/cart/promo/remove');
    if (res.success) {
        const msgEl = document.getElementById('checkoutPromoMessage');
        if (msgEl) {
            msgEl.textContent = 'Промокод удалён';
            msgEl.style.color = 'var(--ink-muted)';
            msgEl.style.display = 'block';
        }
        await loadCheckoutCart();
        if (typeof window.loadCart === 'function') window.loadCart();
    }
}

async function handleCheckoutPagePromoApply() {
    const codeInput = document.getElementById('checkoutPromoInput');
    const msgEl = document.getElementById('checkoutPromoMessage');
    const code = codeInput.value.trim();
    
    msgEl.classList.remove('promo-success-anim', 'promo-error-anim');
    codeInput.style.borderColor = 'var(--hairline-strong)';

    if (!code) {
        msgEl.offsetHeight;
        msgEl.textContent = 'Введите промокод';
        msgEl.style.color = 'var(--danger)';
        msgEl.style.display = 'block';
        msgEl.classList.add('promo-error-anim');
        codeInput.style.borderColor = 'var(--danger)';
        return;
    }

    const res = await apiPost('/api/cart/promo', { code });
    if (res.success) {
        msgEl.offsetHeight;
        msgEl.textContent = res.message || 'Промокод успешно применен!';
        msgEl.style.color = 'var(--success)';
        msgEl.style.display = 'block';
        msgEl.classList.add('promo-success-anim');
        codeInput.style.borderColor = 'var(--success)';
        
        await loadCheckoutCart();
        if (typeof window.loadCart === 'function') window.loadCart();

        const discountRow = document.getElementById('checkoutDiscountRow');
        if (discountRow) {
            discountRow.classList.remove('discount-flash');
            discountRow.offsetHeight;
            discountRow.classList.add('discount-flash');
            setTimeout(() => discountRow.classList.remove('discount-flash'), 1200);
        }
    } else {
        msgEl.offsetHeight;
        msgEl.textContent = res.error || 'Неверный промокод';
        msgEl.style.color = 'var(--danger)';
        msgEl.style.display = 'block';
        msgEl.classList.add('promo-error-anim');
        codeInput.style.borderColor = 'var(--danger)';
    }
}

async function handleCheckoutPageSubmit(event) {
    event.preventDefault();
    const errorEl = document.getElementById('checkout-page-error');
    errorEl.style.display = 'none';

    const submitBtn = document.getElementById('checkoutPageSubmitBtn');
    const origText = submitBtn.textContent;
    submitBtn.disabled = true;
    submitBtn.textContent = 'Оформление заказа...';

    const formData = new FormData(event.target);
    const data = {};
    formData.forEach((value, key) => data[key] = value);

    const res = await apiPost('/api/order/place', data);
    
    submitBtn.disabled = false;
    submitBtn.textContent = origText;

    if (res.success) {
        if (typeof window.loadCart === 'function') window.loadCart();

        const contentDiv = document.getElementById('checkoutContent');
        contentDiv.innerHTML = `
            <div style="max-width: 580px; margin: 3rem auto; background: #FFFFFF; border: 1px solid var(--hairline); border-radius: 8px; padding: 3.5rem 2.5rem; text-align: center;">
                <div style="width: 64px; height: 64px; background: rgba(53,104,53,0.08); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1.5rem; color: var(--success);">
                    <svg viewBox="0 0 24 24" style="width: 30px; height: 30px; fill: none; stroke: currentColor; stroke-width: 2;"><path d="M20 6 9 17l-5-5"/></svg>
                </div>
                <h1 style="font-size: 1.6rem; font-weight: 500; color: var(--ink); margin: 0 0 0.85rem;">Заказ успешно оформлен!</h1>
                <p style="font-size: 0.88rem; color: var(--ink-muted); line-height: 1.65; margin-bottom: 2rem;">
                    Номер вашего заказа: <strong style="color: var(--ink); font-size: 1rem;">${res.order_number}</strong>.<br>
                    Мы отправили подтверждение на ваш email. Наш менеджер свяжется с вами в ближайшее время для подтверждения деталей.
                </p>
                <div style="display: flex; gap: 0.85rem; justify-content: center; flex-wrap: wrap;">
                    <a href="{{ route('home') }}" class="btn-primary">На главную</a>
                    @if($currentUser)
                        <a href="{{ route('profile') }}" class="btn-secondary-outline">Личный кабинет</a>
                    @endif
                </div>
            </div>
        `;
    } else {
        let errMsg = res.error || 'Произошла ошибка при создании заказа';
        if (res.errors) {
            errMsg = Object.values(res.errors).flat().join('\n');
        }
        errorEl.innerText = errMsg;
        errorEl.style.display = 'block';
        window.scrollTo({ top: 0, behavior: 'smooth' });
    }
}
</script>
@endsection
