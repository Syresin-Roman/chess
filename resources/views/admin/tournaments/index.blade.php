@extends('layouts.app')
@section('title', 'Управление турнирами')
@section('content')
<div class="row"><h1>Управление турнирами</h1>
    <span><a class="btn small" href="{{ route('admin.tournaments.create') }}">+ Новый турнир</a>
    <a class="btn small alt" href="{{ route('admin.players.index') }}">Игроки</a></span></div>
<div class="scroll"><table>
    <thead><tr><th>Название</th><th>Даты</th><th>Система</th><th>Статус</th><th>Уч.</th><th>Тур</th><th></th></tr></thead>
    <tbody>
    @foreach($tournaments as $t)
        <tr><td>{{ $t->title }}</td>
            <td>{{ $t->start_date->format('d.m.Y') }}</td><td>{{ $t->system_label }}</td>
            <td><span class="badge {{ $t->status }}">{{ $t->status_label }}</span></td>
            <td>{{ $t->players_count }}</td><td>{{ $t->current_round }}/{{ $t->rounds_count }}</td>
            <td class="nowrap">
                <a href="{{ route('admin.tournaments.edit', $t) }}">Открыть</a>
                <form method="POST" action="{{ route('admin.tournaments.destroy', $t) }}" class="inline" onsubmit="return confirm('Удалить турнир вместе с партиями?')">@csrf @method('DELETE')<button class="link danger">Удалить</button></form>
            </td></tr>
    @endforeach
    </tbody>
</table></div>
@endsection
