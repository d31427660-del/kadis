@extends('layouts.app')

@section('title', 'KADIS — Обмен и возврат товаров')
@section('meta_description', 'Правила обмена и возврата товаров в интернет-магазине KADIS. Узнайте, как вернуть товар ненадлежащего качества или произвести обмен согласно законодательству РБ.')

@section('content')
<div class="page-shell">
    <div style="max-width: 960px; margin: 0 auto; padding: 0 var(--container-px); text-align: left;">
        <div class="breadcrumbs-bar">
            <a href="{{ route('home') }}">Главная</a>
            <span>/</span>
            <span class="current">Обмен и возврат</span>
        </div>

        <div class="editorial-card">
            <h1 style="font-size: clamp(1.7rem, 2.8vw, 2.2rem); font-weight: 500; color: var(--ink); margin: 0 0 1.75rem; line-height: 1.2; border-bottom: 1px solid var(--hairline); padding-bottom: 1.25rem;">
                Обмен и возврат товаров
            </h1>

            <div style="font-size: 0.88rem; color: var(--ink-soft); line-height: 1.8; margin-bottom: 2rem;">
                Уважаемые покупатели! Во избежание конфликтных ситуаций предлагаем Вам ознакомиться с выдержками из законодательных актов Республики Беларусь, регламентирующих порядок обмена и возврата товаров. Данные правила носят обязательный характер как для продавцов, так и для покупателей.
            </div>

            <div style="background: rgba(158,63,71,0.05); border: 1px solid rgba(158,63,71,0.35); border-radius: 6px; padding: 1.65rem; margin-bottom: 2.5rem; display: flex; gap: 1.25rem; align-items: start;">
                <svg viewBox="0 0 24 24" style="width: 22px; height: 22px; fill: none; stroke: var(--danger); stroke-width: 1.8; flex-shrink: 0; margin-top: 2px;"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0zM12 9v4M12 17h.01"/></svg>
                <div>
                    <h3 style="font-size: 0.88rem; font-weight: 600; color: var(--danger); margin: 0 0 0.45rem; text-transform: uppercase; letter-spacing: 0.06em;">Внимание! Важная информация</h3>
                    <p style="font-size: 0.84rem; color: var(--ink-soft); line-height: 1.65; margin: 0;">
                        Обращаем Ваше внимание, что согласно Постановлению Совета Министров Республики Беларусь от 14 июня 2002 г. № 778 (в редакции постановления Совмина от 20.12.2013 № 1113), <strong>парфюмерно-косметические товары надлежащего качества не подлежат обмену и возврату</strong>.
                    </p>
                </div>
            </div>

            <div style="display: flex; flex-direction: column; gap: 2rem; font-size: 0.88rem; color: var(--ink-muted); line-height: 1.75;">
                <div>
                    <h3 style="font-size: 1.05rem; font-weight: 600; color: var(--ink); margin: 0 0 0.75rem;">Товары ненадлежащего качества</h3>
                    <p style="margin: 0 0 0.85rem;">
                        В случае продажи товаров ненадлежащего качества или обнаружения скрытых дефектов, либо в случае ошибочного вложения неправильного артикула, Покупатель имеет право на:
                    </p>
                    <ul style="padding-left: 1.25rem; display: flex; flex-direction: column; gap: 0.4rem; margin: 0;">
                        <li>Замену недоброкачественного товара товаром надлежащего качества;</li>
                        <li>Соразмерное уменьшение покупной стоимости товара;</li>
                        <li>Незамедлительное безвозмездное устранение недостатков;</li>
                        <li>Расторжение договора розничной купли-продажи и полный возврат уплаченной суммы.</li>
                    </ul>
                </div>

                <div style="border-top: 1px solid var(--hairline); padding-top: 2rem;">
                    <h3 style="font-size: 1.05rem; font-weight: 600; color: var(--ink); margin: 0 0 0.85rem;">Выдержки из законодательства</h3>
                    
                    <div style="display: flex; flex-direction: column; gap: 1.35rem; font-size: 0.82rem; background: var(--bg-subtle); padding: 1.75rem; border-radius: 6px; border: 1px solid var(--hairline);">
                        <div>
                            <strong style="color: var(--ink); display: block; margin-bottom: 0.35rem;">Закон Республики Беларусь «О защите прав потребителей» (Ст. 20)</strong>
                            <p style="margin: 0; font-style: italic;">«В случае обнаружения недостатков товара, свойства которого не позволяют устранить эти недостатки (пищевые продукты, товары бытовой химии, парфюмерно-косметические товары и др.), потребитель вправе потребовать замены такого товара либо соразмерного уменьшения цены.»</p>
                        </div>

                        <div>
                            <strong style="color: var(--ink); display: block; margin-bottom: 0.35rem;">Сроки замены некачественного товара (Ст. 23)</strong>
                            <p style="margin: 0; font-style: italic;">«Продавец обязан заменить товар ненадлежащего качества незамедлительно. При необходимости проведения проверки качества товара продавцом — замена должна быть осуществлена в течение 14 дней со дня предъявления требования.»</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
