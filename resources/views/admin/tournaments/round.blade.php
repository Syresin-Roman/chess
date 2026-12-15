@extends('layouts.app')
@section('title', 'Тур '.$round)
@section('content')
<p><a href="{{ route('admin.tournaments.edit', $tournament) }}">← {{ $tournament->title }}</a></p>
<h1>Тур {{ $round }}</h1>
<div class="scroll"><table>
    <thead><tr><th>Доска</th><th>Белые</th><th>Чёрные</th><th>Результат</th></tr></thead>
    <tbody>
    @foreach($games as $g)
        <tr><td>{{ $g->board }}</td><td>{{ $g->white->full_name }}</td><td>{{ $g->black?->full_name ?? '— (бай)' }}</td>
            <td>
            @if($g->result === 'bye')
                бай (1 очко)
            @else
                <form method="POST" action="{{ route('admin.games.result', $g) }}" class="inline">@csrf
                    <select name="result">
                        @foreach(\App\Models\Game::RESULTS as $k => $v)<option value="{{ $k }}" @selected($g->result === $k)>{{ $v }}</option>@endforeach
                    </select>
                    <button class="btn small">{{ $g->result ? 'Изменить' : 'Записать' }}</button>
                </form>
            @endif
            </td></tr>
    @endforeach
    </tbody>
</table></div>
@endsection
