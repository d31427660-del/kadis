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
.promo-success-anim {
    animation: popSuccess 0.45s cubic-bezier(0.16, 1, 0.3, 1) forwards;
}
.promo-error-anim {
    animation: shakeError 0.4s cubic-bezier(0.16, 1, 0.3, 1) forwards;
}
.discount-flash {
    animation: popSuccess 0.5s cubic-bezier(0.16, 1, 0.3, 1) forwards;
    background-color: rgba(61, 107, 46, 0.08);
}
@media (max-width: 768px) {
    #checkoutContent {
        padding: 0 1rem !important;
    }
}
</style>
<div style="padding-top: 3rem; padding-bottom: 6rem; background: #FAF9F6; min-height: 100vh;">
    <div id="checkoutContent" style="max-width: 1400px; margin: 0 auto; padding: 0 4rem; width: 100%; text-align: left;">
        
        <!-- BREADCRUMBS -->
        <div style="display: flex; flex-direction: row; align-items: center; justify-content: flex-start; gap: 0.4rem; font-size: 0.76rem; font-family: var(--sans); letter-spacing: 0.05em; color: var(--text-muted); margin-bottom: 2rem;">
            <a href="{{ route('home') }}" style="color: var(--text-muted); text-decoration: none; transition: color 0.2s;" onmouseover="this.style.color='var(--burgundy)'" onmouseout="this.style.color='var(--text-muted)'">Главная</a>
            <span style="margin: 0 0.5rem; opacity: 0.5;">/</span>
            <a href="{{ route('catalog') }}" style="color: var(--text-muted); text-decoration: none; transition: color 0.2s;" onmouseover="this.style.color='var(--burgundy)'" onmouseout="this.style.color='var(--text-muted)'">Каталог</a>
            <span style="margin: 0 0.5rem; opacity: 0.5;">/</span>
            <span style="color: var(--burgundy); font-weight: 500;">Оформление заказа</span>
        </div>

        <h1 style="font-family: var(--serif); font-size: 2.2rem; font-weight: 300; color: var(--burgundy); margin: 0 0 2.5rem; line-height: 1.1;">Оформление заказа</h1>

        <div id="checkoutMainGrid" style="display: grid; grid-template-columns: 1.2fr 1fr; gap: 4rem; align-items: start;">
            
            <!-- LEFT: CHECKOUT FORM -->
            <div>
                <form onsubmit="handleCheckoutPageSubmit(event)">
                    <div id="checkout-page-error" style="display: none; background: rgba(139,67,86,0.06); border: 0.5px solid var(--rose-dark); color: var(--rose-dark); font-family: var(--sans); font-size: 0.78rem; padding: 0.8rem; border-radius: 4px; margin-bottom: 1.5rem; line-height: 1.4;"></div>
                    
                    <!-- Section 1: Customer Info -->
                    <div style="background: #fff; border: 0.5px solid rgba(168,130,62,0.15); border-radius: 8px; padding: 2rem; margin-bottom: 2rem; box-shadow: 0 4px 20px rgba(0,0,0,0.01);">
                        <h3 style="font-family: var(--serif); font-size: 1.25rem; font-weight: 400; color: var(--burgundy); margin: 0 0 1.5rem; border-bottom: 0.5px solid rgba(168,130,62,0.1); padding-bottom: 0.4rem;">1. Личные данные</h3>
                        <div class="checkout-form-row" style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1rem;">
                            <div>
                                <label style="display: block; font-family: var(--sans); font-size: 0.7rem; letter-spacing: 0.05em; text-transform: uppercase; color: var(--text-muted); margin-bottom: 0.4rem; font-weight: 500;">ФИО / Имя</label>
                                <input type="text" name="customer_name" value="{{ $currentUser ? $currentUser->name : '' }}" required style="width: 100%; border: 0.5px solid rgba(168,130,62,0.3); background: #FAF9F6; padding: 0.8rem 1rem; border-radius: 4px; color: var(--burgundy); font-family: var(--sans); font-size: 0.82rem; outline: none;">
                            </div>
                            <div>
                                <label style="display: block; font-family: var(--sans); font-size: 0.7rem; letter-spacing: 0.05em; text-transform: uppercase; color: var(--text-muted); margin-bottom: 0.4rem; font-weight: 500;">Телефон</label>
                                <input type="tel" name="customer_phone" value="{{ $currentUser ? $currentUser->phone : '' }}" required pattern="^\+?[0-9\s\-\(\)]{7,20}$" title="Введите корректный номер телефона, например +375 (29) 123-45-67" placeholder="+375 (XX) XXX-XX-XX" style="width: 100%; border: 0.5px solid rgba(168,130,62,0.3); background: #FAF9F6; padding: 0.8rem 1rem; border-radius: 4px; color: var(--burgundy); font-family: var(--sans); font-size: 0.82rem; outline: none;">
                            </div>
                        </div>
                        <div>
                            <label style="display: block; font-family: var(--sans); font-size: 0.7rem; letter-spacing: 0.05em; text-transform: uppercase; color: var(--text-muted); margin-bottom: 0.4rem; font-weight: 500;">Email</label>
                            <input type="email" name="customer_email" value="{{ $currentUser ? $currentUser->email : '' }}" required style="width: 100%; border: 0.5px solid rgba(168,130,62,0.3); background: #FAF9F6; padding: 0.8rem 1rem; border-radius: 4px; color: var(--burgundy); font-family: var(--sans); font-size: 0.82rem; outline: none;">
                        </div>
                    </div>

                    <!-- Section 2: Delivery method -->
                    <div style="background: #fff; border: 0.5px solid rgba(168,130,62,0.15); border-radius: 8px; padding: 2rem; margin-bottom: 2rem; box-shadow: 0 4px 20px rgba(0,0,0,0.01);">
                        <h3 style="font-family: var(--serif); font-size: 1.25rem; font-weight: 400; color: var(--burgundy); margin: 0 0 1.5rem; border-bottom: 0.5px solid rgba(168,130,62,0.1); padding-bottom: 0.4rem;">2. Способ доставки</h3>
                        
                        <!-- Radio buttons for delivery options -->
                        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(130px, 1fr)); gap: 1rem; margin-bottom: 1.5rem;">
                            <label style="border: 0.5px solid rgba(168,130,62,0.3); border-radius: 6px; padding: 1rem 0.5rem; text-align: center; cursor: pointer; display: flex; flex-direction: column; align-items: center; gap: 0.5rem; transition: border-color 0.2s;" id="deliv-opt-pickup">
                                <input type="radio" name="delivery_method" value="pickup" checked onchange="toggleDeliveryFields('pickup')" style="accent-color: var(--burgundy);">
                                <span style="font-family: var(--sans); font-size: 0.76rem; font-weight: 600; text-transform: uppercase; color: var(--burgundy);">Самовывоз</span>
                                <span style="font-size: 0.65rem; color: var(--text-muted);">Бесплатно (Минск)</span>
                            </label>
                            <label style="border: 0.5px solid rgba(168,130,62,0.3); border-radius: 6px; padding: 1rem 0.5rem; text-align: center; cursor: pointer; display: flex; flex-direction: column; align-items: center; gap: 0.5rem; transition: border-color 0.2s;" id="deliv-opt-courier">
                                <input type="radio" name="delivery_method" value="courier" onchange="toggleDeliveryFields('courier')" style="accent-color: var(--burgundy);">
                                <span style="font-family: var(--sans); font-size: 0.76rem; font-weight: 600; text-transform: uppercase; color: var(--burgundy);">Курьером</span>
                                <span style="font-size: 0.65rem; color: var(--text-muted);">7 р. (от 100 р. бесплатно)</span>
                            </label>
                            <label style="border: 0.5px solid rgba(168,130,62,0.3); border-radius: 6px; padding: 1rem 0.5rem; text-align: center; cursor: pointer; display: flex; flex-direction: column; align-items: center; gap: 0.5rem; transition: border-color 0.2s;" id="deliv-opt-belpost">
                                <input type="radio" name="delivery_method" value="belpost" onchange="toggleDeliveryFields('belpost')" style="accent-color: var(--burgundy);">
                                <span style="font-family: var(--sans); font-size: 0.76rem; font-weight: 600; text-transform: uppercase; color: var(--burgundy);">Белпочта</span>
                                <span style="font-size: 0.65rem; color: var(--text-muted);">6 р. (от 100 р. бесплатно)</span>
                            </label>
                            <label style="border: 0.5px solid rgba(168,130,62,0.3); border-radius: 6px; padding: 1rem 0.5rem; text-align: center; cursor: pointer; display: flex; flex-direction: column; align-items: center; gap: 0.5rem; transition: border-color 0.2s;" id="deliv-opt-europost">
                                <input type="radio" name="delivery_method" value="europost" onchange="toggleDeliveryFields('europost')" style="accent-color: var(--burgundy);">
                                <span style="font-family: var(--sans); font-size: 0.76rem; font-weight: 600; text-transform: uppercase; color: var(--burgundy);">Европочта</span>
                                <span style="font-size: 0.65rem; color: var(--text-muted);">5 р. (от 100 р. бесплатно)</span>
                            </label>
                        </div>

                        <!-- 1. Самовывоз (Pickup) -->
                        <div id="deliveryPickupBlock" style="display: block; background: #FAF9F6; border: 0.5px solid rgba(168,130,62,0.15); padding: 1.5rem; border-radius: 6px; font-family: var(--sans); font-size: 0.76rem; color: var(--text-muted); line-height: 1.5;">
                            📍 <strong>Пункт самовывоза:</strong> г. Минск, ул. Лобанка, 81.<br>
                            Заказ можно забрать в заранее согласованное время.
                        </div>

                        <!-- 2. Курьер (Courier) -->
                        <div id="deliveryCourierBlock" style="display: none;">
                            <div class="checkout-form-row" style="display: grid; grid-template-columns: 2fr 1fr; gap: 1rem; margin-bottom: 1rem;">
                                <div>
                                    <label style="display: block; font-family: var(--sans); font-size: 0.7rem; letter-spacing: 0.05em; text-transform: uppercase; color: var(--text-muted); margin-bottom: 0.4rem; font-weight: 500;">Город *</label>
                                    <input type="text" name="city" id="checkoutCityInput" placeholder="Минск" style="width: 100%; border: 0.5px solid rgba(168,130,62,0.3); background: #FAF9F6; padding: 0.8rem 1rem; border-radius: 4px; color: var(--burgundy); font-family: var(--sans); font-size: 0.82rem; outline: none;">
                                </div>
                                <div>
                                    <label style="display: block; font-family: var(--sans); font-size: 0.7rem; letter-spacing: 0.05em; text-transform: uppercase; color: var(--text-muted); margin-bottom: 0.4rem; font-weight: 500;">Индекс</label>
                                    <input type="text" name="zip" id="checkoutZipInput" placeholder="220000" style="width: 100%; border: 0.5px solid rgba(168,130,62,0.3); background: #FAF9F6; padding: 0.8rem 1rem; border-radius: 4px; color: var(--burgundy); font-family: var(--sans); font-size: 0.82rem; outline: none;">
                                </div>
                            </div>
                            <div class="checkout-form-row" style="display: grid; grid-template-columns: 2fr 1fr; gap: 1rem; margin-bottom: 1rem;">
                                <div>
                                    <label style="display: block; font-family: var(--sans); font-size: 0.7rem; letter-spacing: 0.05em; text-transform: uppercase; color: var(--text-muted); margin-bottom: 0.4rem; font-weight: 500;">Улица *</label>
                                    <input type="text" name="courier_street" id="courier_street" placeholder="пр-т Независимости" style="width: 100%; border: 0.5px solid rgba(168,130,62,0.3); background: #FAF9F6; padding: 0.8rem 1rem; border-radius: 4px; color: var(--burgundy); font-family: var(--sans); font-size: 0.82rem; outline: none;">
                                </div>
                                <div>
                                    <label style="display: block; font-family: var(--sans); font-size: 0.7rem; letter-spacing: 0.05em; text-transform: uppercase; color: var(--text-muted); margin-bottom: 0.4rem; font-weight: 500;">Дом *</label>
                                    <input type="text" name="courier_house" id="courier_house" placeholder="10" style="width: 100%; border: 0.5px solid rgba(168,130,62,0.3); background: #FAF9F6; padding: 0.8rem 1rem; border-radius: 4px; color: var(--burgundy); font-family: var(--sans); font-size: 0.82rem; outline: none;">
                                </div>
                            </div>
                            <div class="checkout-form-row" style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 1rem;">
                                <div>
                                    <label style="display: block; font-family: var(--sans); font-size: 0.7rem; letter-spacing: 0.05em; text-transform: uppercase; color: var(--text-muted); margin-bottom: 0.4rem; font-weight: 500;">Квартира *</label>
                                    <input type="text" name="courier_apt" id="courier_apt" placeholder="15" style="width: 100%; border: 0.5px solid rgba(168,130,62,0.3); background: #FAF9F6; padding: 0.8rem 1rem; border-radius: 4px; color: var(--burgundy); font-family: var(--sans); font-size: 0.82rem; outline: none;">
                                </div>
                                <div>
                                    <label style="display: block; font-family: var(--sans); font-size: 0.7rem; letter-spacing: 0.05em; text-transform: uppercase; color: var(--text-muted); margin-bottom: 0.4rem; font-weight: 500;">Подъезд *</label>
                                    <input type="text" name="courier_entrance" id="courier_entrance" placeholder="2" style="width: 100%; border: 0.5px solid rgba(168,130,62,0.3); background: #FAF9F6; padding: 0.8rem 1rem; border-radius: 4px; color: var(--burgundy); font-family: var(--sans); font-size: 0.82rem; outline: none;">
                                </div>
                                <div>
                                    <label style="display: block; font-family: var(--sans); font-size: 0.7rem; letter-spacing: 0.05em; text-transform: uppercase; color: var(--text-muted); margin-bottom: 0.4rem; font-weight: 500;">Этаж *</label>
                                    <input type="text" name="courier_floor" id="courier_floor" placeholder="5" style="width: 100%; border: 0.5px solid rgba(168,130,62,0.3); background: #FAF9F6; padding: 0.8rem 1rem; border-radius: 4px; color: var(--burgundy); font-family: var(--sans); font-size: 0.82rem; outline: none;">
                                </div>
                            </div>
                        </div>

                        <!-- 3. Белпочта (Belpost) -->
                        <div id="deliveryBelpostBlock" style="display: none;">
                            <!-- ФИО -->
                            <div class="checkout-form-row" style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 1rem; margin-bottom: 1rem;">
                                <div>
                                    <label style="display: block; font-family: var(--sans); font-size: 0.7rem; letter-spacing: 0.05em; text-transform: uppercase; color: var(--text-muted); margin-bottom: 0.4rem; font-weight: 500;">Фамилия *</label>
                                    <input type="text" name="bp_surname" id="bp_surname" placeholder="Иванов" style="width: 100%; border: 0.5px solid rgba(168,130,62,0.3); background: #FAF9F6; padding: 0.8rem 1rem; border-radius: 4px; color: var(--burgundy); font-family: var(--sans); font-size: 0.82rem; outline: none;">
                                </div>
                                <div>
                                    <label style="display: block; font-family: var(--sans); font-size: 0.7rem; letter-spacing: 0.05em; text-transform: uppercase; color: var(--text-muted); margin-bottom: 0.4rem; font-weight: 500;">Имя *</label>
                                    <input type="text" name="bp_firstname" id="bp_firstname" placeholder="Иван" style="width: 100%; border: 0.5px solid rgba(168,130,62,0.3); background: #FAF9F6; padding: 0.8rem 1rem; border-radius: 4px; color: var(--burgundy); font-family: var(--sans); font-size: 0.82rem; outline: none;">
                                </div>
                                <div>
                                    <label style="display: block; font-family: var(--sans); font-size: 0.7rem; letter-spacing: 0.05em; text-transform: uppercase; color: var(--text-muted); margin-bottom: 0.4rem; font-weight: 500;">Отчество *</label>
                                    <input type="text" name="bp_patronymic" id="bp_patronymic" placeholder="Иванович" style="width: 100%; border: 0.5px solid rgba(168,130,62,0.3); background: #FAF9F6; padding: 0.8rem 1rem; border-radius: 4px; color: var(--burgundy); font-family: var(--sans); font-size: 0.82rem; outline: none;">
                                </div>
                            </div>
                            
                            <!-- Область, Город, Индекс -->
                            <div class="checkout-form-row" style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 1rem; margin-bottom: 1rem;">
                                <div>
                                    <label style="display: block; font-family: var(--sans); font-size: 0.7rem; letter-spacing: 0.05em; text-transform: uppercase; color: var(--text-muted); margin-bottom: 0.4rem; font-weight: 500;">Область *</label>
                                    <input type="text" name="bp_region" id="bp_region" placeholder="Минская область" style="width: 100%; border: 0.5px solid rgba(168,130,62,0.3); background: #FAF9F6; padding: 0.8rem 1rem; border-radius: 4px; color: var(--burgundy); font-family: var(--sans); font-size: 0.82rem; outline: none;">
                                </div>
                                <div>
                                    <label style="display: block; font-family: var(--sans); font-size: 0.7rem; letter-spacing: 0.05em; text-transform: uppercase; color: var(--text-muted); margin-bottom: 0.4rem; font-weight: 500;">Город *</label>
                                    <input type="text" name="bp_city" id="bp_city" placeholder="Минск" style="width: 100%; border: 0.5px solid rgba(168,130,62,0.3); background: #FAF9F6; padding: 0.8rem 1rem; border-radius: 4px; color: var(--burgundy); font-family: var(--sans); font-size: 0.82rem; outline: none;">
                                </div>
                                <div>
                                    <label style="display: block; font-family: var(--sans); font-size: 0.7rem; letter-spacing: 0.05em; text-transform: uppercase; color: var(--text-muted); margin-bottom: 0.4rem; font-weight: 500;">Индекс *</label>
                                    <input type="text" name="bp_index" id="bp_index" placeholder="220000" style="width: 100%; border: 0.5px solid rgba(168,130,62,0.3); background: #FAF9F6; padding: 0.8rem 1rem; border-radius: 4px; color: var(--burgundy); font-family: var(--sans); font-size: 0.82rem; outline: none;">
                                </div>
                            </div>

                            <!-- Улица, Дом, Квартира -->
                            <div class="checkout-form-row" style="display: grid; grid-template-columns: 2fr 1fr 1fr; gap: 1rem; margin-bottom: 1rem;">
                                <div>
                                    <label style="display: block; font-family: var(--sans); font-size: 0.7rem; letter-spacing: 0.05em; text-transform: uppercase; color: var(--text-muted); margin-bottom: 0.4rem; font-weight: 500;">Улица *</label>
                                    <input type="text" name="bp_street" id="bp_street" placeholder="пр-т Независимости" style="width: 100%; border: 0.5px solid rgba(168,130,62,0.3); background: #FAF9F6; padding: 0.8rem 1rem; border-radius: 4px; color: var(--burgundy); font-family: var(--sans); font-size: 0.82rem; outline: none;">
                                </div>
                                <div>
                                    <label style="display: block; font-family: var(--sans); font-size: 0.7rem; letter-spacing: 0.05em; text-transform: uppercase; color: var(--text-muted); margin-bottom: 0.4rem; font-weight: 500;">Дом *</label>
                                    <input type="text" name="bp_house" id="bp_house" placeholder="45" style="width: 100%; border: 0.5px solid rgba(168,130,62,0.3); background: #FAF9F6; padding: 0.8rem 1rem; border-radius: 4px; color: var(--burgundy); font-family: var(--sans); font-size: 0.82rem; outline: none;">
                                </div>
                                <div>
                                    <label style="display: block; font-family: var(--sans); font-size: 0.7rem; letter-spacing: 0.05em; text-transform: uppercase; color: var(--text-muted); margin-bottom: 0.4rem; font-weight: 500;">Квартира</label>
                                    <input type="text" name="bp_apt" id="bp_apt" placeholder="12" style="width: 100%; border: 0.5px solid rgba(168,130,62,0.3); background: #FAF9F6; padding: 0.8rem 1rem; border-radius: 4px; color: var(--burgundy); font-family: var(--sans); font-size: 0.82rem; outline: none;">
                                    <label style="display: flex; align-items: center; gap: 4px; margin-top: 4px; font-size: 0.65rem; color: var(--text-muted); cursor: pointer;">
                                        <input type="checkbox" id="bp_private_house" onchange="document.getElementById('bp_apt').disabled = this.checked; if(this.checked) document.getElementById('bp_apt').value='';" style="accent-color: var(--burgundy);"> Частный дом
                                    </label>
                                </div>
                            </div>

                            <!-- Телефон -->
                            <div>
                                <label style="display: block; font-family: var(--sans); font-size: 0.7rem; letter-spacing: 0.05em; text-transform: uppercase; color: var(--text-muted); margin-bottom: 0.4rem; font-weight: 500;">Номер телефона *</label>
                                <input type="text" name="bp_phone" id="bp_phone" placeholder="+375 (XX) XXX-XX-XX" style="width: 100%; border: 0.5px solid rgba(168,130,62,0.3); background: #FAF9F6; padding: 0.8rem 1rem; border-radius: 4px; color: var(--burgundy); font-family: var(--sans); font-size: 0.82rem; outline: none;">
                            </div>
                        </div>

                        <!-- 4. Европочта (Europost) -->
                        <div id="deliveryEuropostBlock" style="display: none;">
                            <!-- ФИО -->
                            <div class="checkout-form-row" style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 1rem; margin-bottom: 1rem;">
                                <div>
                                    <label style="display: block; font-family: var(--sans); font-size: 0.7rem; letter-spacing: 0.05em; text-transform: uppercase; color: var(--text-muted); margin-bottom: 0.4rem; font-weight: 500;">Фамилия *</label>
                                    <input type="text" name="ep_surname" id="ep_surname" placeholder="Иванов" style="width: 100%; border: 0.5px solid rgba(168,130,62,0.3); background: #FAF9F6; padding: 0.8rem 1rem; border-radius: 4px; color: var(--burgundy); font-family: var(--sans); font-size: 0.82rem; outline: none;">
                                </div>
                                <div>
                                    <label style="display: block; font-family: var(--sans); font-size: 0.7rem; letter-spacing: 0.05em; text-transform: uppercase; color: var(--text-muted); margin-bottom: 0.4rem; font-weight: 500;">Имя *</label>
                                    <input type="text" name="ep_firstname" id="ep_firstname" placeholder="Иван" style="width: 100%; border: 0.5px solid rgba(168,130,62,0.3); background: #FAF9F6; padding: 0.8rem 1rem; border-radius: 4px; color: var(--burgundy); font-family: var(--sans); font-size: 0.82rem; outline: none;">
                                </div>
                            </div>
                            
                            <!-- Телефон -->
                            <div style="margin-bottom: 1rem;">
                                <label style="display: block; font-family: var(--sans); font-size: 0.7rem; letter-spacing: 0.05em; text-transform: uppercase; color: var(--text-muted); margin-bottom: 0.4rem; font-weight: 500;">Номер телефона *</label>
                                <input type="text" name="ep_phone" id="ep_phone" placeholder="+375 (XX) XXX-XX-XX" style="width: 100%; border: 0.5px solid rgba(168,130,62,0.3); background: #FAF9F6; padding: 0.8rem 1rem; border-radius: 4px; color: var(--burgundy); font-family: var(--sans); font-size: 0.82rem; outline: none;">
                            </div>

                            <!-- Номер/адрес отделения европочты -->
                            <div>
                                <label style="display: block; font-family: var(--sans); font-size: 0.7rem; letter-spacing: 0.05em; text-transform: uppercase; color: var(--text-muted); margin-bottom: 0.4rem; font-weight: 500;">Отделение Европочты (номер / адрес) *</label>
                                <input type="text" name="ep_department" id="ep_department" placeholder="Отделение №123 (г. Минск, ул. Гагарина, 5)" style="width: 100%; border: 0.5px solid rgba(168,130,62,0.3); background: #FAF9F6; padding: 0.8rem 1rem; border-radius: 4px; color: var(--burgundy); font-family: var(--sans); font-size: 0.82rem; outline: none;">
                            </div>
                        </div>
                    </div>

                    <!-- Section 3: Payment method & comment -->
                    <div style="background: #fff; border: 0.5px solid rgba(168,130,62,0.15); border-radius: 8px; padding: 2rem; box-shadow: 0 4px 20px rgba(0,0,0,0.01);">
                        <h3 style="font-family: var(--serif); font-size: 1.25rem; font-weight: 400; color: var(--burgundy); margin: 0 0 1.5rem; border-bottom: 0.5px solid rgba(168,130,62,0.1); padding-bottom: 0.4rem;">3. Способ оплаты</h3>
                        
                        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(130px, 1fr)); gap: 1rem; margin-bottom: 1.5rem;">
                            <label style="border: 0.5px solid rgba(168,130,62,0.3); border-radius: 6px; padding: 1rem 0.5rem; text-align: center; cursor: pointer; display: flex; flex-direction: column; align-items: center; gap: 0.5rem; transition: border-color 0.2s;" id="pay-opt-card">
                                <input type="radio" name="payment_method" value="card" checked onchange="updatePaymentCardStyles('card')" style="accent-color: var(--burgundy);">
                                <span id="pay-opt-card-title" style="font-family: var(--sans); font-size: 0.76rem; font-weight: 600; text-transform: uppercase; color: var(--burgundy);">Картой курьеру</span>
                                <span id="pay-opt-card-sub" style="font-size: 0.65rem; color: var(--text-muted);">Или в пункте выдачи</span>
                            </label>
                            <label style="border: 0.5px solid rgba(168,130,62,0.3); border-radius: 6px; padding: 1rem 0.5rem; text-align: center; cursor: pointer; display: flex; flex-direction: column; align-items: center; gap: 0.5rem; transition: border-color 0.2s;" id="pay-opt-cash">
                                <input type="radio" name="payment_method" value="cash" onchange="updatePaymentCardStyles('cash')" style="accent-color: var(--burgundy);">
                                <span id="pay-opt-cash-title" style="font-family: var(--sans); font-size: 0.76rem; font-weight: 600; text-transform: uppercase; color: var(--burgundy);">При получении</span>
                                <span id="pay-opt-cash-sub" style="font-size: 0.65rem; color: var(--text-muted);">Наличными или курьеру</span>
                            </label>
                            <label style="border: 0.5px solid rgba(168,130,62,0.3); border-radius: 6px; padding: 1rem 0.5rem; text-align: center; cursor: pointer; display: flex; flex-direction: column; align-items: center; gap: 0.5rem; transition: border-color 0.2s;" id="pay-opt-erip">
                                <input type="radio" name="payment_method" value="erip" onchange="updatePaymentCardStyles('erip')" style="accent-color: var(--burgundy);">
                                <span id="pay-opt-erip-title" style="font-family: var(--sans); font-size: 0.76rem; font-weight: 600; text-transform: uppercase; color: var(--burgundy);">ЕРИП</span>
                                <span id="pay-opt-erip-sub" style="font-size: 0.65rem; color: var(--text-muted);">Через интернет-банкинг</span>
                            </label>
                        </div>
                        <div style="margin-top: 1.5rem;">
                            <label style="display: block; font-family: var(--sans); font-size: 0.7rem; letter-spacing: 0.05em; text-transform: uppercase; color: var(--text-muted); margin-bottom: 0.4rem; font-weight: 500;">Комментарий к заказу</label>
                            <textarea name="comment" rows="3" placeholder="Особые пожелания к заказу" style="width: 100%; border: 0.5px solid rgba(168,130,62,0.3); background: #FAF9F6; padding: 0.8rem 1rem; border-radius: 4px; color: var(--burgundy); font-family: var(--sans); font-size: 0.82rem; outline: none; resize: none;"></textarea>
                        </div>
                    </div>
                </div>

                <!-- RIGHT: ORDER SUMMARY -->
                <div>
                    <div style="background: #fff; border: 0.5px solid rgba(168,130,62,0.15); border-radius: 8px; padding: 2rem; box-shadow: 0 4px 20px rgba(0,0,0,0.01); text-align: left;">
                        <h3 style="font-family: var(--serif); font-size: 1.25rem; font-weight: 400; color: var(--burgundy); margin: 0 0 1.5rem; border-bottom: 0.5px solid rgba(168,130,62,0.1); padding-bottom: 0.4rem;">Ваш заказ</h3>

                        <!-- Cart Items List container -->
                        <div id="checkoutPageItems" style="display: flex; flex-direction: column; gap: 1.2rem; max-height: 350px; overflow-y: auto; padding-right: 0.3rem; margin-bottom: 1.5rem;">
                            <!-- Filled dynamically via JS -->
                        </div>

                        <!-- Promo code block -->
                        <div style="border-top: 0.5px solid rgba(168,130,62,0.15); padding: 1.5rem 0; margin-bottom: 1rem; display: flex; gap: 0.8rem; align-items: center;">
                            <input type="text" id="checkoutPromoInput" placeholder="Промокод" style="flex-grow: 1; border: 0.5px solid rgba(168,130,62,0.3); background: #FAF9F6; padding: 0.6rem 0.8rem; border-radius: 4px; color: var(--burgundy); font-family: var(--sans); font-size: 0.8rem; outline: none; text-transform: uppercase;">
                            <button type="button" id="checkoutPromoBtn" onclick="handleCheckoutPagePromoAction()" style="border: none; background: var(--burgundy); color: #fff; padding: 0.6rem 1.2rem; font-family: var(--sans); font-size: 0.72rem; letter-spacing: 0.1em; text-transform: uppercase; font-weight: bold; border-radius: 4px; cursor: pointer; transition: background 0.2s;" onmouseover="if(this.textContent !== 'Удалить') this.style.background='var(--champagne)';" onmouseout="if(this.textContent !== 'Удалить') this.style.background='var(--burgundy)';">Применить</button>
                        </div>
                        <div id="checkoutPromoMessage" style="font-family: var(--sans); font-size: 0.74rem; margin-bottom: 1rem; display: none;"></div>

                        <!-- Loyalty Points block -->
                        @if($currentUser)
                        <div id="checkoutPointsBlock" style="border-top: 0.5px solid rgba(168,130,62,0.15); padding: 1.5rem 0; margin-bottom: 1rem;">
                            <label style="display: flex; align-items: center; justify-content: space-between; background: #FAF9F6; border: 0.5px solid rgba(168,130,62,0.3); padding: 0.8rem 1rem; border-radius: 6px; cursor: pointer; width: 100%;">
                                <div style="display: flex; flex-direction: column; text-align: left; gap: 0.2rem;">
                                    <span style="font-family: var(--sans); font-size: 0.8rem; font-weight: 600; color: var(--burgundy);">Использовать бонусные баллы</span>
                                    <span style="font-family: var(--sans); font-size: 0.72rem; color: var(--text-muted);">
                                        Ваш баланс: <strong id="checkoutPointsBalance">{{ $currentUser->loyalty_points }} б.</strong>
                                        <span id="checkoutPointsSpendableSpan" style="display: none;"> (Списание: −<strong id="checkoutPointsSpendable">0</strong> р.)</span>
                                    </span>
                                </div>
                                <input type="checkbox" id="checkoutPointsToggle" onchange="handleCheckoutPagePointsToggle(this)" style="width: 18px; height: 18px; accent-color: var(--burgundy); cursor: pointer; border: 0.5px solid rgba(168,130,62,0.3); border-radius: 3px;">
                            </label>
                            <div id="checkoutPointsMessage" style="font-family: var(--sans); font-size: 0.74rem; margin-top: 0.5rem; display: none;"></div>
                        </div>
                        @endif

                        <!-- Totals list -->
                        <div style="border-top: 0.5px solid rgba(168,130,62,0.15); padding-top: 1.5rem; display: flex; flex-direction: column; gap: 0.7rem; font-family: var(--sans); font-size: 0.82rem; color: var(--text-muted);">
                            <div style="display: flex; justify-content: space-between;">
                                <span>Подытог</span>
                                <span id="checkoutSubtotal" style="color: var(--burgundy); font-weight: 500;">0,00 р.</span>
                            </div>
                            <div id="checkoutDiscountRow" style="display: none; justify-content: space-between; color: var(--rose-dark);">
                                <span>Скидка (промокод)</span>
                                <span id="checkoutDiscount">0,00 р.</span>
                            </div>
                            <div id="checkoutPointsRow" style="display: none; justify-content: space-between; color: var(--rose-dark);">
                                <span>Оплата бонусами</span>
                                <span id="checkoutPointsDiscount">0,00 р.</span>
                            </div>
                            <div style="display: flex; justify-content: space-between;">
                                <span>Доставка</span>
                                <span id="checkoutShipping" style="color: var(--burgundy); font-weight: 500;">0,00 р.</span>
                            </div>
                            <div style="display: flex; justify-content: space-between; border-top: 0.5px solid rgba(168,130,62,0.15); padding-top: 1rem; font-size: 1.1rem; font-weight: bold; color: var(--burgundy); font-family: var(--serif);">
                                <span>Итого</span>
                                <span id="checkoutTotal">0,00 р.</span>
                            </div>
                        </div>
                    </div>

                    <!-- Submission Button -->
                    <div style="margin-top: 1.5rem;">
                        <button type="submit" id="checkoutPageSubmitBtn" class="btn-primary" style="width: 100%; height: 50px; border-radius: 4px; justify-content: center; display: inline-flex; align-items: center; font-family: var(--sans); font-size: 0.82rem; letter-spacing: 0.15em; text-transform: uppercase; font-weight: 600; cursor: pointer; border: none; background: var(--burgundy); color: #fff; transition: background 0.2s;" onmouseover="this.style.background='var(--champagne)';" onmouseout="this.style.background='var(--burgundy)';">
                            Подтвердить и оплатить заказ
                        </button>
                    </div>
                </div>

            </div>
        </form>

        </div>

    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    loadCheckoutCart();
    
    // Sync main contact inputs to delivery sub-forms in real-time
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

// Switch active borders for delivery selection cards
function updateDeliveryCardStyles(method) {
    const methods = ['pickup', 'courier', 'belpost', 'europost'];
    methods.forEach(m => {
        const el = document.getElementById('deliv-opt-' + m);
        if (el) {
            if (m === method) {
                el.style.borderColor = 'var(--burgundy)';
                el.style.borderWidth = '1px';
            } else {
                el.style.borderColor = 'rgba(168,130,62,0.3)';
                el.style.borderWidth = '0.5px';
            }
        }
    });
}

// Switch active borders for payment selection cards
function updatePaymentCardStyles(method) {
    const methods = ['card', 'cash', 'erip'];
    methods.forEach(m => {
        const el = document.getElementById('pay-opt-' + m);
        if (el) {
            if (m === method) {
                el.style.borderColor = 'var(--burgundy)';
                el.style.borderWidth = '1px';
            } else {
                el.style.borderColor = 'rgba(168,130,62,0.3)';
                el.style.borderWidth = '0.5px';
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
    
    // Split name
    const parts = fullNameVal.split(/\s+/);
    let surname = '';
    let firstname = '';
    let patronymic = '';

    if (parts.length >= 3) {
        surname = parts[0];
        firstname = parts[1];
        patronymic = parts.slice(2).join(' ');
    } else if (parts.length === 2) {
        surname = parts[0];
        firstname = parts[1];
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

    // Toggle blocks visibility
    for (const key in blocks) {
        if (blocks[key]) {
            blocks[key].style.display = (key === method) ? 'block' : 'none';
        }
    }

    // Enforce payment method restrictions based on delivery method
    const payOptCard = document.getElementById('pay-opt-card');
    const cardTitle = document.getElementById('pay-opt-card-title');
    const cardSub = document.getElementById('pay-opt-card-sub');
    const cashTitle = document.getElementById('pay-opt-cash-title');
    const cashSub = document.getElementById('pay-opt-cash-sub');

    if (method === 'belpost' || method === 'europost') {
        // Hide card payment option
        if (payOptCard) payOptCard.style.display = 'none';
        
        // Rename cash option to "Наложенным платежом"
        if (cashTitle) cashTitle.textContent = 'Наложенным платежом';
        if (cashSub) cashSub.textContent = 'Оплата при получении в отделении';

        // Auto switch selection from card to erip
        const activePayRadio = document.querySelector('input[name="payment_method"]:checked');
        if (activePayRadio && activePayRadio.value === 'card') {
            const eripRadio = document.querySelector('input[name="payment_method"][value="erip"]');
            if (eripRadio) {
                eripRadio.checked = true;
                updatePaymentCardStyles('erip');
            }
        }
    } else {
        // Show card payment option
        if (payOptCard) payOptCard.style.display = 'flex';
        
        if (method === 'pickup') {
            if (cardTitle) cardTitle.textContent = 'Картой при получении';
            if (cardSub) cardSub.textContent = 'В пункте самовывоза';
            if (cashTitle) cashTitle.textContent = 'Наличными';
            if (cashSub) cashSub.textContent = 'В пункте самовывоза';
        } else { // courier
            if (cardTitle) cardTitle.textContent = 'Картой курьеру';
            if (cardSub) cardSub.textContent = 'Через терминал';
            if (cashTitle) cashTitle.textContent = 'Наличными курьеру';
            if (cashSub) cashSub.textContent = 'Лично при получении';
        }
    }

    // Set/remove required attributes dynamically
    // 1. Courier inputs
    const cityInput = document.getElementById('checkoutCityInput');
    const courierFields = ['checkoutCityInput', 'courier_street', 'courier_house', 'courier_apt', 'courier_entrance', 'courier_floor'];
    courierFields.forEach(id => {
        const input = document.getElementById(id);
        if (input) {
            if (method === 'courier') {
                input.setAttribute('required', 'required');
            } else {
                input.removeAttribute('required');
            }
        }
    });

    // 2. Belpost inputs
    const bpFields = ['bp_surname', 'bp_firstname', 'bp_patronymic', 'bp_region', 'bp_city', 'bp_index', 'bp_street', 'bp_house', 'bp_phone'];
    bpFields.forEach(id => {
        const input = document.getElementById(id);
        if (input) {
            if (method === 'belpost') {
                input.setAttribute('required', 'required');
            } else {
                input.removeAttribute('required');
            }
        }
    });

    // 3. Europost inputs
    const epFields = ['ep_surname', 'ep_firstname', 'ep_phone', 'ep_department'];
    epFields.forEach(id => {
        const input = document.getElementById(id);
        if (input) {
            if (method === 'europost') {
                input.setAttribute('required', 'required');
            } else {
                input.removeAttribute('required');
            }
        }
    });

    // Auto-fill fields based on main customer inputs
    autoFillParsedFields(method);

    // Recalculate shipping cost and final totals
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
            <div style="padding: 2rem 0; text-align: center; font-family: var(--sans); font-size: 0.8rem; color: var(--text-muted);">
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
        const brand = item.brand;
        return `
            <div style="display: flex; justify-content: space-between; align-items: center; font-family: var(--sans); font-size: 0.8rem; border-bottom: 0.5px solid rgba(168,130,62,0.1); padding-bottom: 0.8rem;">
                <div style="display: flex; gap: 0.8rem; align-items: center; text-align: left;">
                    <div style="width: 35px; height: 45px; background: rgba(168,130,62,0.05); border-radius: 4px; display: flex; align-items: center; justify-content: center; overflow: hidden; border: 0.5px solid rgba(168,130,62,0.15);">
                        ${item.image ? `<img src="${item.image}" alt="${name}" style="max-width: 100%; max-height: 100%; object-fit: contain;">` : `
                        <svg viewBox="0 0 70 80" width="18" fill="none"><rect x="10" y="8" width="50" height="65" rx="7" fill="#E8C4C4" stroke="rgba(168,130,62,0.3)" stroke-width="0.7"/></svg>`}
                    </div>
                    <div>
                        <div style="font-size: 0.65rem; color: var(--text-muted); text-transform: uppercase;">${brand}</div>
                        <div style="font-weight: 500; color: var(--burgundy); max-width: 190px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">${name}</div>
                    </div>
                </div>
                <div style="text-align: right;">
                    <div style="color: var(--burgundy); font-weight: 500;">${(item.price * item.qty).toFixed(2).replace('.', ',')} р.</div>
                    <div style="font-size: 0.72rem; color: var(--text-muted);">${item.qty} шт</div>
                </div>
            </div>
        `;
    }).join('');

    // Cache subtotal and discount for dynamic client-side calculations
    window.cartSubtotal = data.totals.subtotal;
    window.cartDiscount = data.totals.discount;
    window.cartPointsDiscount = data.totals.points_applied || 0;

    // Update Totals (Initial call)
    document.getElementById('checkoutSubtotal').textContent = data.totals.subtotal.toFixed(2).replace('.', ',') + ' р.';
    
    const discountRow = document.getElementById('checkoutDiscountRow');
    if (data.totals.discount > 0) {
        discountRow.style.display = 'flex';
        document.getElementById('checkoutDiscount').textContent = '−' + data.totals.discount.toFixed(2).replace('.', ',') + ' р.';
    } else {
        discountRow.style.display = 'none';
    }

    // Points Row in order summary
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

    // Points Toggle and Info Sync (if logged in)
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

    // Sync promo code input and button state
    const promoInput = document.getElementById('checkoutPromoInput');
    const promoBtn = document.getElementById('checkoutPromoBtn');
    const promoMsgEl = document.getElementById('checkoutPromoMessage');

    if (data.totals.promo) {
        if (promoInput) {
            promoInput.value = data.totals.promo.code;
            promoInput.disabled = true;
            promoInput.style.borderColor = '#3D6B2E';
        }
        if (promoBtn) {
            promoBtn.textContent = 'Удалить';
            promoBtn.style.background = '#8B4356';
        }
        if (promoMsgEl) {
            promoMsgEl.textContent = 'Применён промокод: ' + data.totals.promo.code;
            promoMsgEl.style.color = '#3D6B2E';
            promoMsgEl.style.display = 'block';
        }
    } else {
        if (promoInput) {
            if (promoInput.disabled) {
                promoInput.value = '';
            }
            promoInput.disabled = false;
            promoInput.style.borderColor = 'rgba(168,130,62,0.3)';
        }
        if (promoBtn) {
            promoBtn.textContent = 'Применить';
            promoBtn.style.background = 'var(--burgundy)';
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

    // If self-pickup or subtotal >= 100 BYN, delivery is free (0 BYN).
    // If cart is empty (subtotal === 0), delivery is 0.
    // Otherwise: courier = 7 BYN, belpost = 6 BYN, europost = 5 BYN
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
    if (msgEl) {
        msgEl.style.display = 'none';
    }

    if (checkbox.checked) {
        const res = await apiPost('/api/cart/points');
        if (res.success) {
            if (msgEl) {
                msgEl.textContent = res.message || 'Бонусы применены';
                msgEl.style.color = '#3D6B2E';
                msgEl.style.display = 'block';
            }
            await loadCheckoutCart();
            if (typeof window.loadCart === 'function') {
                window.loadCart();
            }
        } else {
            checkbox.checked = false;
            if (msgEl) {
                msgEl.textContent = res.error || 'Не удалось применить бонусы';
                msgEl.style.color = 'var(--rose-dark)';
                msgEl.style.display = 'block';
            }
        }
    } else {
        const res = await apiPost('/api/cart/points/remove');
        if (res.success) {
            if (msgEl) {
                msgEl.textContent = res.message || 'Списание бонусов отменено';
                msgEl.style.color = 'var(--text-muted)';
                msgEl.style.display = 'block';
            }
            await loadCheckoutCart();
            if (typeof window.loadCart === 'function') {
                window.loadCart();
            }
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
            msgEl.style.color = 'var(--text-muted)';
            msgEl.style.display = 'block';
        }
        
        // Reload cart totals
        await loadCheckoutCart();
        
        if (typeof window.loadCart === 'function') {
            window.loadCart();
        }
    }
}

async function handleCheckoutPagePromoApply() {
    const codeInput = document.getElementById('checkoutPromoInput');
    const msgEl = document.getElementById('checkoutPromoMessage');
    const code = codeInput.value.trim();
    
    // Clear previous animation classes and borders
    msgEl.classList.remove('promo-success-anim', 'promo-error-anim');
    codeInput.style.borderColor = 'rgba(168,130,62,0.3)';

    if (!code) {
        msgEl.offsetHeight; // Force reflow
        msgEl.textContent = 'Введите промокод';
        msgEl.style.color = 'var(--rose-dark)';
        msgEl.style.display = 'block';
        msgEl.classList.add('promo-error-anim');
        codeInput.style.borderColor = 'var(--rose-dark)';
        return;
    }

    const res = await apiPost('/api/cart/promo', { code });
    if (res.success) {
        msgEl.offsetHeight; // Force reflow
        msgEl.textContent = res.message || 'Промокод успешно применен!';
        msgEl.style.color = '#3D6B2E';
        msgEl.style.display = 'block';
        msgEl.classList.add('promo-success-anim');
        codeInput.style.borderColor = '#3D6B2E';
        
        // Reload cart totals
        await loadCheckoutCart();
        
        if (typeof window.loadCart === 'function') {
            window.loadCart();
        }

        // Add a beautiful success flash to the discount row
        const discountRow = document.getElementById('checkoutDiscountRow');
        if (discountRow) {
            discountRow.classList.remove('discount-flash');
            discountRow.offsetHeight; // Force reflow
            discountRow.classList.add('discount-flash');
            setTimeout(() => {
                discountRow.classList.remove('discount-flash');
            }, 1200);
        }
    } else {
        msgEl.offsetHeight; // Force reflow
        msgEl.textContent = res.error || 'Неверный промокод';
        msgEl.style.color = 'var(--rose-dark)';
        msgEl.style.display = 'block';
        msgEl.classList.add('promo-error-anim');
        codeInput.style.borderColor = 'var(--rose-dark)';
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

    if (data.delivery_method === 'courier') {
        const street = (data.courier_street || '').trim();
        const house = (data.courier_house || '').trim();
        const apt = (data.courier_apt || '').trim();
        const entrance = (data.courier_entrance || '').trim();
        const floor = (data.courier_floor || '').trim();
        data.address = `ул. ${street}, д. ${house}, кв. ${apt}, подъезд ${entrance}, этаж ${floor}`;
    }

    const res = await apiPost('/api/order/place', data);
    
    submitBtn.disabled = false;
    submitBtn.textContent = origText;

    if (res.success) {
        // Reset local cart variables in app.js if they are in global window scope
        if (typeof window.loadCart === 'function') {
            // Re-load the now cleared cart in sidebar
            window.loadCart();
        }

        // Render Success Page Content right on the checkout page!
        const contentDiv = document.getElementById('checkoutContent');
        contentDiv.innerHTML = `
            <div style="max-width: 600px; margin: 4rem auto; background: #fff; border: 0.5px solid rgba(168,130,62,0.25); border-radius: 12px; padding: 4rem 3rem; box-shadow: 0 10px 40px rgba(30,15,18,0.03); text-align: center;">
                <div style="width: 72px; height: 72px; background: rgba(61,107,46,0.08); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 2rem; color: #3D6B2E; border: 1px solid rgba(61,107,46,0.15);">
                    <svg viewBox="0 0 24 24" style="width: 32px; height: 32px; fill: none; stroke: currentColor; stroke-width: 2;"><path d="M20 6 9 17l-5-5"/></svg>
                </div>
                <h1 style="font-family: var(--serif); font-size: 2.2rem; font-weight: 300; color: var(--burgundy); margin: 0 0 1rem;">Заказ успешно оформлен!</h1>
                <p style="font-family: var(--sans); font-size: 0.9rem; color: var(--text-muted); line-height: 1.6; margin-bottom: 2.5rem;">
                    Номер вашего заказа: <strong style="color: var(--burgundy); font-size: 1.05rem;">${res.order_number}</strong>.<br>
                    Мы отправили подтверждение на ваш email. Наш менеджер свяжется с вами в ближайшее время для подтверждения деталей.
                </p>
                <div style="display: flex; gap: 1.5rem; justify-content: center;">
                    <a href="{{ route('home') }}" class="btn-primary" style="display: inline-flex; border-radius: 4px; padding: 0.8rem 2.2rem;">На главную</a>
                    @if($currentUser)
                        <a href="{{ route('profile') }}" style="display: inline-flex; align-items: center; border: 0.5px solid var(--burgundy); color: var(--burgundy); font-family: var(--sans); font-size: 0.7rem; font-weight: 500; letter-spacing: 0.2em; text-transform: uppercase; padding: 0.8rem 2.2rem; border-radius: 4px; text-decoration: none; transition: all 0.2s;" onmouseover="this.style.background='var(--burgundy)'; this.style.color='#fff';" onmouseout="this.style.background='none'; this.style.color='var(--burgundy)';">Личный кабинет</a>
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
