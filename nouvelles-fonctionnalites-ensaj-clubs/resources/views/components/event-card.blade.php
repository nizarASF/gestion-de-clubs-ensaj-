@props(['event', 'showClub' => true])
<article class="event-card">
    <div class="event-card__date" aria-hidden="true">
        <span class="event-card__day">{{ $event->starts_at->format('d') }}</span>
        <span class="event-card__month">{{ $event->starts_at->translatedFormat('M') }}</span>
    </div>
    <div class="event-card__body">
        <h3>{{ $event->title }}</h3>
        <div class="event-card__meta">
            🕒 {{ $event->starts_at->translatedFormat('l d F Y à H\hi') }}@if($event->ends_at) – {{ $event->ends_at->isSameDay($event->starts_at) ? $event->ends_at->format('H\hi') : $event->ends_at->translatedFormat('d F H\hi') }}@endif
            <br>📍 {{ $event->location }}
            @if($showClub)
                <br>🏷️ <a href="{{ route('clubs.show', $event->club) }}">{{ $event->club->name }}</a>
            @endif
        </div>
        <p class="event-card__desc">{!! nl2br(e($event->description)) !!}</p>
    </div>
</article>
