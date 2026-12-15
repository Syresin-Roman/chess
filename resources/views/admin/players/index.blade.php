@extends('layouts.app')
@section('title', 'Игроки — управление')
@section('content')
<div class="row"><h1>Игроки</h1><a class="btn small" href="{{ route('admin.players.create') }}">+ Добавить игрока</a></div>
<div class="scroll"><table>
    <thead><tr><th>ФИО</th><th>Город</th><th>Разряд</th><th>Рейтинг</th><th></th></tr></thead>
    <tbody>
    @foreach($players as $p)
        <tr><td>{{ $p->full_name }}</td><td>{{ $p->city }}</td><td>{{ $p->rank }}</td><td>{{ $p->rating }}</td>
            <td class="nowrap"><a href="{{ route('admin.players.edit', $p) }}">Изменить</a>
            <form method="POST" action="{{ route('admin.players.destroy', $p) }}" class="inline" onsubmit="return confirm('Удалить игрока?')">@csrf @method('DELETE')<button class="link danger">Удалить</button></form></td></tr>
    @endforeach
    </tbody>
</table></div>
@endsection
