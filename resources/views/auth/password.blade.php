@extends('layouts.app')
@section('title', 'Смена пароля')
@section('content')
<h1>Смена пароля</h1>
<form method="POST" action="{{ route('password.update') }}" class="form narrow">
    @csrf @method('PUT')
    <label>Текущий пароль<input type="password" name="current_password" required autocomplete="current-password"></label>
    <label>Новый пароль (не менее 6 символов)<input type="password" name="password" required autocomplete="new-password"></label>
    <label>Повторите новый пароль<input type="password" name="password_confirmation" required autocomplete="new-password"></label>
    <button class="btn">Сохранить</button>
</form>
@endsection
