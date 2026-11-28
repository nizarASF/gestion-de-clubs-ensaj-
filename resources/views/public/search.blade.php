@extends('layouts.app')
@section('title', 'Recherche — Ensaj Clubs')
@section('content')
    <x-breadcrumb :items="[['label' => 'Accueil', 'url' => route('home')], ['label' => 'Recherche']]" />
    <h1>Recherche</h1>
    <form method="GET" action="{{ route('search') }}" class="search-form card" role="search">
        <input type="search" name="q" value="{{ $q }}" placeholder="Nom d'un club, mot-clé d'un post ou d'un événement…" maxlength="100" autofocus aria-label="Recherche">
        <button class="btn" type="submit">Rechercher</button>
    </form>

    @if($q === '')
        <div class="empty-state mt-2">Tapez au moins 2 caractères pour lancer une recherche.</div>
    @elseif(mb_strlen($q) < 2)
        <div class="empty-state mt-2">Tapez au moins 2 caractères.</div>
    @elseif($total === 0)
        <div class="empty-state mt-2">Aucun résultat pour « {{ $q }} ».</div>
    @else
        <p class="muted mt-2">{{ $total }} résultat{{ $total > 1 ? 's' : '' }} pour « {{ $q }} »</p>

        @if($clubs->isNotEmpty())
            <section class="section">
                <div class="section-head"><h2>Clubs ({{ $clubs->count() }})</h2></div>
                <div class="grid grid-cards">
                    @foreach($clubs as $club)<x-club-card :club="$club" />@endforeach
                </div>
            </section>
        @endif

        @if($posts->isNotEmpty())
            <section class="section">
                <div class="section-head"><h2>Posts ({{ $posts->count() }})</h2></div>
                @foreach($posts as $post)
                    <a class="search-result" href="{{ route('clubs.show', $post->club) }}#post-{{ $post->id }}">
                        <strong>{{ $post->title }}</strong>
                        <span class="muted">{{ $post->club->name }} · {{ $post->published_at?->format('d/m/Y') }}</span>
                        <span>{{ \Illuminate\Support\Str::limit($post->body, 160) }}</span>
                    </a>
                @endforeach
            </section>
        @endif

        @if($events->isNotEmpty())
            <section class="section">
                <div class="section-head"><h2>Événements ({{ $events->count() }})</h2></div>
                @foreach($events as $event)
                    <a class="search-result" href="{{ route('clubs.show', $event->club) }}#evenements">
                        <strong>{{ $event->title }}</strong>
                        <span class="muted">{{ $event->club->name }} · {{ $event->starts_at->format('d/m/Y H:i') }} · {{ $event->location }}@if($event->starts_at->isPast()) · passé @endif</span>
                        <span>{{ \Illuminate\Support\Str::limit($event->description, 160) }}</span>
                    </a>
                @endforeach
            </section>
        @endif
    @endif
@endsection
