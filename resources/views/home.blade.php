@extends('layouts.app')
@section('content')
<section class="hero">
    <h1>Шахматные турниры онлайн</h1>
    <p>Регистрация участников, жеребьёвка туров, результаты партий и турнирные таблицы — в одном месте.</p>
    <a class="btn" href="{{ route('tournaments.index') }}">Все турниры</a>
</section>

<h2>Текущие и ближайшие турниры</h2>
<div class="grid">
    @forelse($current as $t)
        @include('tournaments._card', ['t' => $t])
    @empty
        <p class="muted">Сейчас нет открытых турниров.</p>
    @endforelse
</div>

<div class="cols">
    <div>
        <h2>Недавно завершённые</h2>
        @forelse($finished as $t)
            <p><a href="{{ route('tournaments.show', $t) }}">{{ $t->title }}</a> <span class="muted">· {{ $t->end_date->format('d.m.Y') }}</span></p>
        @empty
            <p class="muted">Пока нет завершённых турниров.</p>
        @endforelse
    </div>
    <div>
        <h2>Лучшие по рейтингу</h2>
        <ol class="top5">
            @foreach($top as $p)
                <li><a href="{{ route('players.show', $p) }}">{{ $p->full_name }}</a> — <b>{{ $p->rating }}</b></li>
            @endforeach
        </ol>
    </div>
</div>
@endsection
