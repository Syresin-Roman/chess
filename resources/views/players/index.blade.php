@extends('layouts.app')
@section('title', 'Игроки')
@section('content')
<h1>Рейтинг игроков</h1>
<form method="GET" class="filters">
    <input name="q" value="{{ request('q') }}" placeholder="Фамилия, имя или город">
    <button class="btn small">Найти</button>
</form>
<div class="scroll"><table>
    <thead><tr><th>№</th><th>Игрок</th><th>Город</th><th>Разряд</th><th>Рейтинг</th></tr></thead>
    <tbody>
    @forelse($players as $p)
        <tr><td>{{ $players->firstItem() + $loop->index }}</td>
            <td><a href="{{ route('players.show', $p) }}">{{ $p->full_name }}</a></td>
            <td>{{ $p->city }}</td><td>{{ $p->rank }}</td><td><b>{{ $p->rating }}</b></td></tr>
    @empty
        <tr><td colspan="5" class="muted">Игроки не найдены.</td></tr>
    @endforelse
    </tbody>
</table></div>
{{ $players->links('pagination::simple-default') }}
@endsection
