<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Шахматный турнир')</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
<header class="top">
    <div class="wrap bar">
        <a class="logo" href="{{ route('home') }}">♞ Шахматный турнир</a>
        <nav>
            <a href="{{ route('tournaments.index') }}">Турниры</a>
            <a href="{{ route('players.index') }}">Игроки</a>
            @auth
                @if(auth()->user()->isAdmin())
                    <a href="{{ route('admin.tournaments.index') }}">Управление</a>
                @endif
                <a class="who" href="{{ route('password.edit') }}" title="Сменить пароль">{{ auth()->user()->name }}</a>
                <a href="{{ route('password.edit') }}">Пароль</a>
                <form method="POST" action="{{ route('logout') }}" class="inline">@csrf<button class="link">Выйти</button></form>
            @else
                <a href="{{ route('login') }}">Вход</a>
                <a href="{{ route('register') }}" class="btn small">Регистрация</a>
            @endauth
        </nav>
    </div>
</header>

<main class="wrap">
    @if(session('ok'))<div class="flash ok">{{ session('ok') }}</div>@endif
    @if(session('error'))<div class="flash err">{{ session('error') }}</div>@endif
    @if($errors->any())
        <div class="flash err"><ul>@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
    @endif
    @yield('content')
</main>

<footer class="foot">ИС «Шахматный турнир» · Курсовой проект · БПОУ ОО «ОмАвиат» · {{ date('Y') }}</footer>
</body>
</html>
