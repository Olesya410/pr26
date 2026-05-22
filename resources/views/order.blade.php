@extends('layouts.app')
@section('content')
<style>
    /* --- ОСНОВНЫЕ НАСТРОЙКИ И ТИПАГРФИКА --- */
:root {
    --color-bg-main: #f7f3ef;
    --color-bg-card: #fffaf0;
    --color-bg-white: #ffffff;
    --color-text-main: #4a3a2d;
    --color-text-muted: #6b5543;
    --color-accent: #d88d54; /* Оранжевый акцент */
    --font-main: 'Inter', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
}

body {
    font-family: var(--font-main);
}

/* --- КОНТЕЙНЕР СТРАНИЦЫ --- */
.orders-container {
    max-width: 1000px;
    margin: 40px auto;
    padding: 20px;
    background-color: var(--color-bg-card);
    border-radius: 16px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
}

.orders-container h2 {
    margin-bottom: 25px;
    color: var(--color-text-main);
    font-size: 1.75rem;
    text-align: center;
}

.orders-list {
    display: flex;
    flex-direction: column;
    gap: 25px; /* Отступ между карточками заказов */
}

/* --- СТИЛИ КАРТОЧКИ ЗАКАЗА (order-card) --- */
.order-card {
    background-color: var(--color-bg-white);
    border-radius: 16px;
    padding: 25px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.04);
    
    /* --- НОВОЕ: ОТДЕЛЯЕМ КАЖДЫЙ ЗАКАЗ --- */
    border-bottom: 1px solid rgba(0, 0, 0, 0.08); /* Светлая линия снизу */
    margin-bottom: 25px; /* Отступ после каждого заказа */
}

/* Убираем линию и отступ у последнего заказа в списке */
.order-card:last-child {
    border-bottom: none;
    margin-bottom: 0;
}

/* Верхняя часть (Статус) */
.order-top {
     display: flex;
     justify-content: flex-end; /* Прижимаем статус вправо */
     margin-bottom: 20px; /* Отступ от контента сверху */
 }

 .order-status {
     padding: 8px 16px;
     border-radius: 20px;
     font-size: 0.9rem;
     font-weight: bold;
     text-transform: uppercase;
     letter-spacing: 0.5px;
 }
 .order-status.in-process { background: #e1f5eb; color: #2e7d32; } /* Зеленый */
 .order-status.completed { background: #e8f0fe; color: #1565c0; } /* Синий */
 .order-status.canceled { background: #fdecea; color: #c62828; } /* Красный */

/* Список товаров */
.order-products {
     display: flex;
     flex-direction: column;
     gap: 18px; /* Отступ между товарами */
     margin-bottom: 25px; /* Отступ перед нижней частью */
 }

 /* Один товар в заказе */
 .order-product {
     display: flex; /* Выстраиваем картинку, инфо и цену в ряд */
     align-items: center; /* Вертикальное выравнивание по центру */
     gap: 18px; /* Отступы между блоками внутри товара */
 }

 .order-img {
     width: 80px;
     height: 80px;
     object-fit: cover; /* Картинка заполняет блок без искажений */
     border-radius: 10px;
 }

 .order-info {
     flex-grow: 1; /* Занимает всё доступное место по ширине */
 }

 .order-name {
     font-size: 1rem;
     font-weight: bold;
     color: var(--color-text-main);
 }

 .order-meta {
     font-size: 0.9rem;
     color: var(--color-text-muted);
 }

 .order-price {
      font-size: 1.1rem;
      font-weight: bold;
      color: var(--color-accent);
      white-space: nowrap; /* Цена и валюта не переносятся на новую строку */
  }

/* Нижняя часть (Итого и Адрес) */
.order-bottom {
    display: flex; /* Выстраиваем Итого и Адрес в ряд */
    justify-content: space-between; /* Разносим по разным сторонам */
    align-items: center; /* Вертикальное выравнивание по центру */
}

.order-total,
.order-address {
    font-size: 1rem;
}

.order-total span,
.order-address span {
    font-weight: bold;
}
</style>
<div class="container mb-4">
    <div class="">
        <h2 class="h2-about">Оформленные заказы</h2>
        <div class="orders-list">
            <div class="order-card">
            @foreach($orders as $order)
                <div class="order-top">
                    <div class="order-status"><strong>В обработке</strong></div>
                </div>
                <div class="order-products">
                    @foreach($order->items as $item)
                    <div class="order-product">
                        <img src="/images/products/card1.webp" class="order-img">
                        <div class="order-info">
                            <div class="order-name">{{ $item->product->title }}</div>
                            <div class="order-meta">{{ $item->quantity }}</div>
                        </div>
                        <div class="order-price">{{ $item->price}} ₽</div>
                    </div>
                    @endforeach
                </div>
                <div class="order-bottom">
                    <div class="order-total">
                        Итого: <span>{{ $order->total }} ₽</span>
                    </div>

                    <div class="order-address">
                        Адрес: {{ $order->address }}
                    </div>
                </div>
            @endforeach
            </div>

            {{-- <p class="empty">У вас пока нет заказов</p> --}}

        </div>

    </div>
</div>

@endsection