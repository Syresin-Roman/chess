@extends('layouts.app')
@section('title', 'Турниры')
@section('content')
<h1>Турниры</h1>
<form method="GET" class="filters">
    <input name="q" value="{{ request('q') }}" placeholder="Поиск по названию">
    <select name="status">
        <option value="">Все статусы</option>
        @foreach(\App\Models\Tournament::STATUSES as $k => $v)
            <option value="{{ $k }}" @selected(request('status') === $k)>{{ $v }}</option>
        @endforeach
    </select>
    <button class="btn small">Найти</button>
</form>
<div class="grid">
    @forelse($tournaments as $t)
        @include('tournaments._card', ['t' => $t])
    @empty
        <p class="muted">Турниры не найдены.</p>
    @endforelse
</div>
{{ $tournaments->links('pagination::simple-default') }}
@endsection
