@extends('layouts.app')
@section('title', 'Agenda — Ensaj Clubs')
@section('content')
    <x-breadcrumb :items="[['label' => 'Accueil', 'url' => route('home')], ['label' => 'Agenda']]" />
    <div class="page-head">
        <div>
            <h1>Agenda des clubs</h1>
            <p class="muted" style="margin:0;">Tous les événements à venir, validés par le BDE.</p>
        </div>
    </div>

    @php $currentMonth = null; @endphp
    @forelse($events as $event)
        @php $month = ucfirst($event->starts_at->translatedFormat('F Y')); @endphp
        @if($month !== $currentMonth)
            <h2 class="agenda-month">{{ $month }}</h2>
            @php $currentMonth = $month; @endphp
        @endif
        <x-event-card :event="$event" />
    @empty
        <div class="empty-state">Aucun événement à venir pour le moment.</div>
    @endforelse
    {{ $events->links() }}
@endsection
