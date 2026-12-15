@extends('layouts.app')
@section('title', 'Регистрация')
@section('content')
<h1>Регистрация игрока</h1>
<form method="POST" action="{{ route('register') }}" class="form narrow">
    @csrf
    <label>Фамилия<input name="last_name" value="{{ old('last_name') }}" required></label>
    <label>Имя<input name="first_name" value="{{ old('first_name') }}" required></label>
    <label>Отчество<input name="patronymic" value="{{ old('patronymic') }}"></label>
    <label>Дата рождения<input type="date" name="birth_date" value="{{ old('birth_date') }}" required></label>
    <label>Город<input name="city" value="{{ old('city') }}" required></label>
    <label>E-mail<input type="email" name="email" value="{{ old('email') }}" required></label>
    <label>Пароль (не менее 6 символов)<input type="password" name="password" required></label>
    <label>Повторите пароль<input type="password" name="password_confirmation" required></label>
    <button class="btn">Зарегистрироваться</button>
</form>
@endsection
