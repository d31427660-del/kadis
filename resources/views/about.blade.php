@extends('layouts.app')

@section('title', 'KADIS — О нас')
@section('meta_description', 'О компании KADIS. Узнайте больше о нашей миссии, ценностях и принципах выбора лучшей премиальной косметики для вашей красоты и здоровья.')

@section('content')
<main style="padding-top: 150px; padding-bottom: 6rem; background: #FAF9F6; min-height: 100vh;">
    <div style="max-width: 900px; margin: 0 auto; padding: 0 1.5rem; text-align: left;">
        
        <!-- Breadcrumbs -->
        <div style="display: flex; gap: 0.4rem; font-size: 0.76rem; font-family: var(--sans); letter-spacing: 0.05em; color: var(--text-muted); margin-bottom: 2rem;">
            <a href="{{ route('home') }}" style="color: var(--text-muted); text-decoration: none; transition: color 0.2s;" onmouseover="this.style.color='var(--burgundy)'" onmouseout="this.style.color='var(--text-muted)'">Главная</a>
            <span style="opacity: 0.5;">/</span>
            <span style="color: var(--burgundy); font-weight: 500;">О нас</span>
        </div>

        <div style="background: #fff; border: 0.5px solid rgba(168,130,62,0.15); border-radius: 12px; padding: 4rem 3.5rem; box-shadow: 0 10px 45px rgba(30,15,18,0.02); overflow: hidden; position: relative;">
            <!-- Background Decoration Pattern -->
            <div style="position: absolute; top: -100px; right: -100px; width: 300px; height: 300px; border-radius: 50%; background: rgba(201,160,106,0.03); pointer-events: none;"></div>
            
            <h1 style="font-family: var(--serif); font-size: 2.6rem; font-weight: 300; color: var(--burgundy); margin: 0 0 2rem; line-height: 1.15; border-bottom: 0.5px solid rgba(168,130,62,0.15); padding-bottom: 1.5rem;">
                История <em>KADIS</em>
            </h1>

            <div style="font-family: var(--serif); font-size: 1.35rem; line-height: 1.65; color: var(--rose-dark); font-style: italic; margin-bottom: 2.5rem; max-width: 780px;">
                «Привет! Меня зовут Екатерина, и это наш семейный интернет-магазин американской и корейской косметики. Я очень хочу помочь вам с выбором действительно работающего ухода.»
            </div>

            <div style="font-family: var(--sans); font-size: 0.88rem; color: var(--text-muted); line-height: 1.8; margin-bottom: 3.5rem;">
                Мы ценим доверие каждого клиента и скрупулезно подходим к нашему ассортименту. Ниже приведены ключевые принципы, на которых строится вся работа KADIS.
            </div>

            <!-- Principles Grid -->
            <div style="display: grid; grid-template-columns: 1fr; gap: 2.5rem; font-family: var(--sans);">
                
                <div style="display: flex; gap: 1.5rem; align-items: start;">
                    <div style="font-family: var(--serif); font-size: 2.5rem; font-weight: 300; color: var(--champagne); line-height: 1; flex-shrink: 0; min-width: 40px;">01</div>
                    <div>
                        <h3 style="font-size: 1.05rem; font-weight: 600; color: var(--burgundy); margin: 0 0 0.5rem; text-transform: uppercase; letter-spacing: 0.05em;">Проверенная косметика</h3>
                        <p style="font-size: 0.85rem; color: var(--text-muted); line-height: 1.6; margin: 0;">Мы продаем только ту косметику, которую попробовали лично и на которую получили положительные отзывы от постоянных клиентов. Вы можете быть абсолютно уверены в действенности любого из представленных брендов.</p>
                    </div>
                </div>

                <div style="display: flex; gap: 1.5rem; align-items: start;">
                    <div style="font-family: var(--serif); font-size: 2.5rem; font-weight: 300; color: var(--champagne); line-height: 1; flex-shrink: 0; min-width: 40px;">02</div>
                    <div>
                        <h3 style="font-size: 1.05rem; font-weight: 600; color: var(--burgundy); margin: 0 0 0.5rem; text-transform: uppercase; letter-spacing: 0.05em;">Удобная доставка</h3>
                        <p style="font-size: 0.85rem; color: var(--text-muted); line-height: 1.6; margin: 0;">Доставка должна быть простой и оперативной. По городу Минску мы привезем заказ бесплатно в удобное для вас время при сумме от 100 рублей. По всей Беларуси отправим посылку Белпочтой или Европочтой бесплатно также при заказе от 100 рублей.</p>
                    </div>
                </div>

                <div style="display: flex; gap: 1.5rem; align-items: start;">
                    <div style="font-family: var(--serif); font-size: 2.5rem; font-weight: 300; color: var(--champagne); line-height: 1; flex-shrink: 0; min-width: 40px;">03</div>
                    <div>
                        <h3 style="font-size: 1.05rem; font-weight: 600; color: var(--burgundy); margin: 0 0 0.5rem; text-transform: uppercase; letter-spacing: 0.05em;">Приятные скидки</h3>
                        <p style="font-size: 0.85rem; color: var(--text-muted); line-height: 1.6; margin: 0;">Пользуйтесь нашими промокодами: получите скидку 2% на весь заказ при сумме от 150 рублей, а если ваш заказ превышает 250 рублей, ваша скидка составит 3%.</p>
                    </div>
                </div>

                <div style="display: flex; gap: 1.5rem; align-items: start;">
                    <div style="font-family: var(--serif); font-size: 2.5rem; font-weight: 300; color: var(--champagne); line-height: 1; flex-shrink: 0; min-width: 40px;">04</div>
                    <div>
                        <h3 style="font-size: 1.05rem; font-weight: 600; color: var(--burgundy); margin: 0 0 0.5rem; text-transform: uppercase; letter-spacing: 0.05em;">Любой способ расчета</h3>
                        <p style="font-size: 0.85rem; color: var(--text-muted); line-height: 1.6; margin: 0;">Наличный, безналичный расчет, оплата картами рассрочки («Карта покупок») и ЕРИП. ЕРИП — отличный и удобный вариант для оплаты подарков вашим близким.</p>
                    </div>
                </div>

                <div style="display: flex; gap: 1.5rem; align-items: start;">
                    <div style="font-family: var(--serif); font-size: 2.5rem; font-weight: 300; color: var(--champagne); line-height: 1; flex-shrink: 0; min-width: 40px;">05</div>
                    <div>
                        <h3 style="font-size: 1.05rem; font-weight: 600; color: var(--burgundy); margin: 0 0 0.5rem; text-transform: uppercase; letter-spacing: 0.05em;">Индивидуальный подбор</h3>
                        <p style="font-size: 0.85rem; color: var(--text-muted); line-height: 1.6; margin: 0;">Мы с радостью поможем вам подобрать уходовые средства и составить индивидуальную программу бьюти-рутины в соответствии с вашим возрастом, типом кожи и ее текущими потребностями.</p>
                    </div>
                </div>

                <div style="display: flex; gap: 1.5rem; align-items: start;">
                    <div style="font-family: var(--serif); font-size: 2.5rem; font-weight: 300; color: var(--champagne); line-height: 1; flex-shrink: 0; min-width: 40px;">06</div>
                    <div>
                        <h3 style="font-size: 1.05rem; font-weight: 600; color: var(--burgundy); margin: 0 0 0.5rem; text-transform: uppercase; letter-spacing: 0.05em;">Сертификаты соответствия</h3>
                        <p style="font-size: 0.85rem; color: var(--text-muted); line-height: 1.6; margin: 0;">Мы работаем исключительно с официальными дистрибьюторами. Вся продукция сертифицирована, и мы можем вложить копии документов соответствия в ваш заказ по запросу.</p>
                    </div>
                </div>

            </div>

            <!-- Footer Message -->
            <div style="margin-top: 4rem; padding-top: 2.5rem; border-top: 0.5px solid rgba(168,130,62,0.15); text-align: center;">
                <p style="font-family: var(--serif); font-size: 1.6rem; color: var(--burgundy); margin-bottom: 0.5rem;">Спасибо, что вы с нами!</p>
                <p style="font-family: var(--sans); font-size: 0.82rem; color: var(--text-muted); margin: 0;">Остались вопросы? Пишите нам в Instagram <a href="https://www.instagram.com/kadis_by/" target="_blank" style="color: var(--champagne); font-weight: 600; text-decoration: none;">@kadis_by</a> или звоните <a href="tel:+375296434494" style="color: var(--burgundy); font-weight: 600; text-decoration: none;">+375 (29) 643-44-94</a></p>
            </div>

        </div>
    </div>
</main>
@endsection
