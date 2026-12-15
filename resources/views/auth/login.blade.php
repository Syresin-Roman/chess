@extends('layouts.app')
@section('title', 'Вход')
@section('content')
<h1>Вход</h1>
<form method="POST" action="{{ route('login') }}" class="form narrow">
    @csrf
    <label>E-mail<input type="email" name="email" value="{{ old('email') }}" required autofocus></label>
    <label>Пароль<input type="password" name="password" required></label>
    <label class="check"><input type="checkbox" name="remember" value="1"> Запомнить меня</label>
    <button class="btn">Войти</button>
    <p class="muted">Нет аккаунта? <a href="{{ route('register') }}">Зарегистрироваться</a></p>
</form>
@endsection
