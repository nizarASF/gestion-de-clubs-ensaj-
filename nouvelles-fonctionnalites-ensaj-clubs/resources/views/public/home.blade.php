@extends('layouts.app')
@section('title', 'Accueil — Ensaj Clubs')
@section('content')
    <x-breadcrumb :items="[['label' => 'Accueil']]" />
    <section class="hero">
        <div class="hero__content">
            <span class="hero__badge">🎓 ENSA El Jadida</span>
            <h1>Welcome to <span class="hero__accent">Ensaj Clubs</span></h1>
            
            <div class="hero__actions">
                <a href="#nos-clubs" class="btn hero__btn-primary">Découvrir les clubs</a>
                @guest
                    <a href="{{ route('register') }}" class="btn hero__btn-ghost">Créer un compte étudiant</a>
                @endguest
            </div>
        </div>

    </section>

    @if($events->isNotEmpty())
        <section class="section" style="margin-top: 0;">
            <div class="section-head"><h2>Prochains événements</h2><a href="{{ route('events.index') }}">Voir l'agenda complet →</a></div>
            <div class="grid grid-events">
                @foreach($events as $event)<x-event-card :event="$event" />@endforeach
            </div>
        </section>
    @endif

    <div id="nos-clubs" class="section-head"><h2>Nos clubs</h2><span class="muted">{{ $clubs->count() }} clubs actifs</span></div>
    <div class="grid grid-cards">
        @forelse($clubs as $club)
            <x-club-card :club="$club" />
        @empty
            <div class="empty-state">Aucun club actif pour le moment.</div>
        @endforelse
    </div>
@endsection
