@extends('layouts.app')
@section('title', $tournament->exists ? 'Редактирование турнира' : 'Новый турнир')
@section('content')
<h1>{{ $tournament->exists ? 'Турнир: '.$tournament->title : 'Новый турнир' }}</h1>
<form method="POST" class="form" action="{{ $tournament->exists ? route('admin.tournaments.update', $tournament) : route('admin.tournaments.store') }}">
    @csrf @if($tournament->exists) @method('PUT') @endif
    <label>Название<input name="title" value="{{ old('title', $tournament->title) }}" required></label>
    <div class="two">
        <label>Город<input name="city" value="{{ old('city', $tournament->city) }}" required></label>
        <label>Место проведения<input name="venue" value="{{ old('venue', $tournament->venue) }}" required></label>
        <label>Дата начала<input type="date" name="start_date" value="{{ old('start_date', optional($tournament->start_date)->format('Y-m-d')) }}" required></label>
        <label>Дата окончания<input type="date" name="end_date" value="{{ old('end_date', optional($tournament->end_date)->format('Y-m-d')) }}" required></label>
        <label>Количество туров<input type="number" name="rounds_count" min="1" max="15" value="{{ old('rounds_count', $tournament->rounds_count) }}" required></label>
        <label>Контроль времени<input name="time_control" value="{{ old('time_control', $tournament->time_control) }}" required></label>
        <label>Система
            <select name="system">@foreach(\App\Models\Tournament::SYSTEMS as $k => $v)<option value="{{ $k }}" @selected(old('system', $tournament->system) === $k)>{{ $v }}</option>@endforeach</select></label>
        <label>Статус
            <select name="status">@foreach(\App\Models\Tournament::STATUSES as $k => $v)<option value="{{ $k }}" @selected(old('status', $tournament->status) === $k)>{{ $v }}</option>@endforeach</select></label>
    </div>
    <label>Описание<textarea name="description" rows="3">{{ old('description', $tournament->description) }}</textarea></label>
    <button class="btn">Сохранить</button>
</form>

@if($tournament->exists)
<h2>Участники ({{ $tournament->players->count() }})</h2>
@if($tournament->current_round == 0)
<form method="POST" action="{{ route('admin.tournaments.participants.add', $tournament) }}" class="filters">
    @csrf
    <select name="player_id">@foreach($free as $p)<option value="{{ $p->id }}">{{ $p->full_name }} ({{ $p->rating }})</option>@endforeach</select>
    <button class="btn small">Добавить</button>
</form>
@endif
<div class="scroll"><table>
    <thead><tr><th>Игрок</th><th>Рейтинг</th><th></th></tr></thead>
    <tbody>
    @foreach($tournament->players->sortByDesc('rating') as $p)
        <tr><td>{{ $p->full_name }}</td><td>{{ $p->rating }}</td>
            <td>@if($tournament->current_round == 0)
                <form method="POST" action="{{ route('admin.tournaments.participants.remove', [$tournament, $p]) }}" class="inline">@csrf @method('DELETE')<button class="link danger">Исключить</button></form>
            @endif</td></tr>
    @endforeach
    </tbody>
</table></div>

<h2>Туры</h2>
<form method="POST" action="{{ route('admin.tournaments.next-round', $tournament) }}">@csrf
    <button class="btn" @disabled($tournament->status === 'finished')>Провести жеребьёвку следующего тура</button></form>
@if($tournament->current_round > 0)
<form method="POST" action="{{ route('admin.tournaments.cancel-round', $tournament) }}" onsubmit="return confirm('Отменить тур {{ $tournament->current_round }}? Его пары и результаты будут удалены.')">@csrf @method('DELETE')
    <button class="link danger">Отменить тур {{ $tournament->current_round }}</button></form>
@endif
<p>
@for($i = 1; $i <= $tournament->current_round; $i++)
    <a class="btn small alt" href="{{ route('admin.tournaments.round', [$tournament, $i]) }}">Тур {{ $i }}</a>
@endfor
</p>
@endif
@endsection
