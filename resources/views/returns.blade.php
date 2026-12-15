@extends('layouts.app')

@section('title', 'KADIS — Обмен и возврат товаров')
@section('meta_description', 'Правила обмена и возврата товаров в интернет-магазине KADIS. Узнайте, как вернуть товар ненадлежащего качества или произвести обмен согласно законодательству РБ.')

@section('content')
<main style="padding-top: 150px; padding-bottom: 6rem; background: #FAF9F6; min-height: 100vh;">
    <div style="max-width: 900px; margin: 0 auto; padding: 0 1.5rem; text-align: left;">
        
        <!-- Breadcrumbs -->
        <div style="display: flex; gap: 0.4rem; font-size: 0.76rem; font-family: var(--sans); letter-spacing: 0.05em; color: var(--text-muted); margin-bottom: 2rem;">
            <a href="{{ route('home') }}" style="color: var(--text-muted); text-decoration: none; transition: color 0.2s;" onmouseover="this.style.color='var(--burgundy)'" onmouseout="this.style.color='var(--text-muted)'">Главная</a>
            <span style="opacity: 0.5;">/</span>
            <span style="color: var(--burgundy); font-weight: 500;">Обмен и возврат</span>
        </div>

        <div style="background: #fff; border: 0.5px solid rgba(168,130,62,0.15); border-radius: 12px; padding: 4rem 3.5rem; box-shadow: 0 10px 45px rgba(30,15,18,0.02); overflow: hidden;">
            
            <h1 style="font-family: var(--serif); font-size: 2.6rem; font-weight: 300; color: var(--burgundy); margin: 0 0 2rem; line-height: 1.15; border-bottom: 0.5px solid rgba(168,130,62,0.15); padding-bottom: 1.5rem;">
                Обмен и возврат товаров
            </h1>

            <div style="font-family: var(--sans); font-size: 0.88rem; color: var(--text-muted); line-height: 1.8; margin-bottom: 2.5rem;">
                Уважаемые покупатели! Во избежание конфликтных ситуаций предлагаем Вам ознакомиться с выдержками из законодательных актов Республики Беларусь, регламентирующих порядок обмена и возврата товаров. Данные правила носят обязательный характер как для продавцов, так и для покупателей.
            </div>

            <!-- Warning Card: Cosmetics are not returnable -->
            <div style="background: rgba(139,67,86,0.05); border: 0.5px solid var(--rose-dark); border-radius: 8px; padding: 2rem; margin-bottom: 3rem; display: flex; gap: 1.5rem; align-items: start;">
                <svg viewBox="0 0 24 24" style="width: 24px; height: 24px; fill: none; stroke: var(--rose-dark); stroke-width: 1.8; flex-shrink: 0; margin-top: 2px;"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0zM12 9v4M12 17h.01"/></svg>
                <div>
                    <h3 style="font-size: 0.95rem; font-weight: 600; color: var(--rose-dark); margin: 0 0 0.5rem; text-transform: uppercase; letter-spacing: 0.05em;">Внимание! Важная информация</h3>
                    <p style="font-size: 0.85rem; color: var(--text-muted); line-height: 1.6; margin: 0;">
                        Обращаем Ваше внимание, что согласно Постановлению Совета Министров Республики Беларусь от 14 июня 2002 г. № 778 (в редакции постановления Совмина от 20.12.2013 № 1113), <strong>парфюмерно-косметические товары надлежащего качества не подлежат обмену и возврату</strong>.
                    </p>
                </div>
            </div>

            <!-- Content details -->
            <div style="display: flex; flex-direction: column; gap: 2rem; font-family: var(--sans); font-size: 0.88rem; color: var(--text-muted); line-height: 1.7;">
                
                <div>
                    <h3 style="font-size: 1.1rem; font-weight: 600; color: var(--burgundy); margin: 0 0 0.8rem;">Товары ненадлежащего качества</h3>
                    <p style="margin: 0 0 1rem;">
                        В случае продажи товаров ненадлежащего качества или обнаружения скрытых дефектов, либо в случае ошибочного вложения неправильного артикула, Покупатель имеет право на:
                    </p>
                    <ul style="padding-left: 1.2rem; display: flex; flex-direction: column; gap: 0.4rem; margin: 0;">
                        <li>Замену недоброкачественного товара товаром надлежащего качества;</li>
                        <li>Соразмерное уменьшение покупной стоимости товара;</li>
                        <li>Незамедлительное безвозмездное устранение недостатков;</li>
                        <li>Расторжение договора розничной купли-продажи и полный возврат уплаченной суммы.</li>
                    </ul>
                </div>

                <div style="border-top: 0.5px solid rgba(168,130,62,0.15); padding-top: 2rem;">
                    <h3 style="font-size: 1.1rem; font-weight: 600; color: var(--burgundy); margin: 0 0 0.8rem;">Выдержки из законодательства</h3>
                    
                    <div style="display: flex; flex-direction: column; gap: 1.5rem; font-size: 0.8rem; background: var(--ivory); padding: 2rem; border-radius: 8px; border: 0.5px solid rgba(168,130,62,0.15); margin-top: 1rem;">
                        <div>
                            <strong style="color: var(--burgundy); display: block; margin-bottom: 0.4rem;">Закон Республики Беларусь «О защите прав потребителей» (Ст. 20)</strong>
                            <p style="margin: 0; font-style: italic;">«В случае обнаружения недостатков товара, свойства которого не позволяют устранить эти недостатки (пищевые продукты, товары бытовой химии, парфюмерно-косметические товары и др.), потребитель вправе потребовать замены такого товара либо соразмерного уменьшения цены.»</p>
                        </div>

                        <div>
                            <strong style="color: var(--burgundy); display: block; margin-bottom: 0.4rem;">Сроки замены некачественного товара (Ст. 23)</strong>
                            <p style="margin: 0; font-style: italic;">«Продавец обязан заменить товар ненадлежащего качества незамедлительно. При необходимости проведения проверки качества товара продавцом — замена должна быть осуществлена в течение 14 дней со дня предъявления требования.»</p>
                        </div>
                    </div>
                </div>

            </div>

        </div>
    </div>
</main>
@endsection
