@extends('layouts.app')

@section('content')

<style>

    .cabinet-wrapper {
        display: flex;
        min-height: 70vh;
        background: #f7f3ef;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 4px 20px rgba(0,0,0,0.05);
    }

    /* ЛЕВАЯ ПАНЕЛЬ */
    .cabinet-sidebar {
        width: 250px;
        background: #D88D54;
        padding: 20px;
        display: flex;
        flex-direction: column;
        gap: 12px;
    }
    .info-box{
        background: #D88D54 !important;
        color: #f3ebe4 !important;
    }    

    .cabinet-sidebar h3 {
        margin-bottom: 10px;
        color:  #fff1df !important;
        font-weight: 600;
    }

    .cabinet-sidebar a,
    .cabinet-sidebar button {
        display: block;
        padding: 10px 12px;
        border-radius: 8px;
        text-decoration: none;
        color: #4a3a2d;
        background: #f3ebe4;
        border: none;
        text-align: left;
        cursor: pointer;
        transition: 0.2s;
        font-size: 14px;
    }

    .cabinet-sidebar a:hover,
    .cabinet-sidebar button:hover {
        background: #d9c8b8;
    }

    /* ПРАВАЯ ЧАСТЬ */
    .cabinet-content {
        flex: 1;
        padding: 30px;
        background: #f5e4cf !important;
    }

    .cabinet-content h2 {
        margin-bottom: 20px;
    }

    .info-box {
        background: #f7f3ef;
        padding: 20px;
        border-radius: 10px;
        color: #4a3a2d;
        line-height: 1.6;
    }

    .user-card {
        background: #fff;
        border: 1px solid #e8dcd0;
        padding: 15px;
        border-radius: 10px;
        margin-bottom: 15px;
    }
    .cabinet-wrapper{
            border: var(--beige) 1px solid ;

    }
</style>

<div class="container py-4">

    <div class="cabinet-wrapper">

        <!-- ЛЕВАЯ ПАНЕЛЬ -->
        <div class="cabinet-sidebar">

            <h3>Личный кабинет</h3>

            <a href="/cart">Корзина</a>
            <a href="/orders">Заказы</a>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit">Выход</button>
            </form>

        </div>

        <!-- ПРАВАЯ ЧАСТЬ -->
        <div class="cabinet-content">
            <h2 class="h2-about">Ваши данные</h2>
            
            <div class="info-box">
                Добро пожаловать в ваш личный кабинет 🐾
            </div><br>

            <div class="user-card">
                <strong>Имя:</strong> {{ auth()->user()->name }}
            </div>

            <div class="user-card">
                <strong>Email:</strong> {{ auth()->user()->email }}
            </div>
        </div>

    </div>

</div>

@endsection