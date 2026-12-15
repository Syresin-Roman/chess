@extends('layouts.app')
@section('title', $tournament->title)
@section('content')
<span class="badge {{ $tournament->status }}">{{ $tournament->status_label }}</span>
<h1>{{ $tournament->title }}</h1>
<p class="muted">{{ $tournament->city }}, {{ $tournament->venue }} · {{ $tournament->start_date->format('d.m.Y') }} — {{ $tournament->end_date->format('d.m.Y') }}<br>
{{ $tournament->system_label }} · туров: {{ $tournament->rounds_count }} (сыграно {{ $tournament->current_round }}) · контроль времени {{ $tournament->time_control }}</p>
@if($tournament->description)<p>{{ $tournament->description }}</p>@endif

@auth
    @if($tournament->status === 'registration' && auth()->user()->player)
        @if($isRegistered)
            <form method="POST" action="{{ route('tournaments.unregister', $tournament) }}" class="inline">@csrf @method('DELETE')<button class="btn danger">Отозвать заявку</button></form>
        @else
            <form method="POST" action="{{ route('tournaments.register', $tournament) }}" class="inline">@csrf<button class="btn">Подать заявку на участие</button></form>
        @endif
    @endif
@else
    @if($tournament->status === 'registration')<p><a href="{{ route('login') }}">Войдите</a>, чтобы подать заявку на участие.</p>@endif
@endauth

<h2>Турнирная таблица</h2>
@if(count($table))
<div class="scroll"><table>
    <thead><tr><th>Место</th><th>Участник</th><th>Рейтинг</th><th>Партий</th><th>Очки</th><th>Бухгольц</th></tr></thead>
    <tbody>
    @foreach($table as $r)
        <tr><td>{{ $r['place'] }}</td>
            <td><a href="{{ route('players.show', $r['player']) }}">{{ $r['player']->full_name }}</a></td>
            <td>{{ $r['player']->rating }}</td><td>{{ $r['games'] }}</td>
            <td><b>{{ rtrim(rtrim(number_format($r['points'], 1, '.', ''), '0'), '.') ?: '0' }}</b></td>
            <td>{{ rtrim(rtrim(number_format($r['buchholz'], 1, '.', ''), '0'), '.') ?: '0' }}</td></tr>
    @endforeach
    </tbody>
</table></div>
@else
    <p class="muted">Участников пока нет.</p>
@endif

@foreach($rounds as $no => $games)
    <h2>Тур {{ $no }}</h2>
    <div class="scroll"><table>
        <thead><tr><th>Доска</th><th>Белые</th><th>Результат</th><th>Чёрные</th></tr></thead>
        <tbody>
        @foreach($games as $g)
            <tr><td>{{ $g->board }}</td><td>{{ $g->white->short_name }}</td>
                <td class="c">{{ $g->result_label }}</td><td>{{ $g->black?->short_name ?? '—' }}</td></tr>
        @endforeach
        </tbody>
    </table></div>
@endforeach
@endsection
