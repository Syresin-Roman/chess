<article class="card">
    <span class="badge {{ $t->status }}">{{ $t->status_label }}</span>
    <h3><a href="{{ route('tournaments.show', $t) }}">{{ $t->title }}</a></h3>
    <p class="muted">{{ $t->city }}, {{ $t->venue }}</p>
    <p>{{ $t->start_date->format('d.m.Y') }} — {{ $t->end_date->format('d.m.Y') }}<br>
       {{ $t->system_label }}, {{ $t->rounds_count }} тур., контроль {{ $t->time_control }}</p>
</article>
