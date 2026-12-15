@extends('layouts.app')
@section('title', $player->exists ? 'Редактирование игрока' : 'Новый игрок')
@section('content')
<h1>{{ $player->exists ? 'Игрок: '.$player->full_name : 'Новый игрок' }}</h1>
<form method="POST" class="form narrow" action="{{ $player->exists ? route('admin.players.update', $player) : route('admin.players.store') }}">
    @csrf @if($player->exists) @method('PUT') @endif
    <label>Фамилия<input name="last_name" value="{{ old('last_name', $player->last_name) }}" required></label>
    <label>Имя<input name="first_name" value="{{ old('first_name', $player->first_name) }}" required></label>
    <label>Отчество<input name="patronymic" value="{{ old('patronymic', $player->patronymic) }}"></label>
    <label>Дата рождения<input type="date" name="birth_date" value="{{ old('birth_date', optional($player->birth_date)->format('Y-m-d')) }}" required></label>
    <label>Город<input name="city" value="{{ old('city', $player->city) }}" required></label>
    <label>Рейтинг<input type="number" name="rating" min="0" max="3000" value="{{ old('rating', $player->rating) }}" required></label>
    <label>Разряд<select name="rank">@foreach(\App\Models\Player::RANKS as $r)<option @selected(old('rank', $player->rank) === $r)>{{ $r }}</option>@endforeach</select></label>
    <button class="btn">Сохранить</button>
</form>
@endsection
