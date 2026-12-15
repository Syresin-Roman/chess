@extends('layouts.app')
@section('title', $player->full_name)
@section('content')
<h1>{{ $player->full_name }}</h1>
<p class="muted">{{ $player->city }} · дата рождения {{ $player->birth_date->format('d.m.Y') }} · разряд: {{ $player->rank }} · рейтинг <b>{{ $player->rating }}</b></p>

<h2>Турниры</h2>
@forelse($tournaments as $t)
    <p><a href="{{ route('tournaments.show', $t) }}">{{ $t->title }}</a> <span class="muted">· {{ $t->start_date->format('d.m.Y') }}</span></p>
@empty
    <p class="muted">Игрок ещё не участвовал в турнирах.</p>
@endforelse

<h2>Партии</h2>
<div class="scroll"><table>
    <thead><tr><th>Турнир</th><th>Тур</th><th>Белые</th><th>Результат</th><th>Чёрные</th></tr></thead>
    <tbody>
    @forelse($games as $g)
        <tr><td>{{ $g->tournament->title }}</td><td>{{ $g->round }}</td><td>{{ $g->white->short_name }}</td>
            <td class="c">{{ $g->result_label }}</td><td>{{ $g->black?->short_name ?? '—' }}</td></tr>
    @empty
        <tr><td colspan="5" class="muted">Партий нет.</td></tr>
    @endforelse
    </tbody>
</table></div>
@endsection
