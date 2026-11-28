@extends('layouts.app')
@section('title', 'Événements du club — Ensaj Clubs')
@section('content')
    <x-breadcrumb :items="[['label' => 'Accueil', 'url' => route('home')], ['label' => 'Espace membre', 'url' => route('manage.dashboard')], ['label' => 'Événements']]" />
    <div class="page-head">
        <h1>Événements de mon club</h1>
        <a class="btn" href="{{ route('manage.events.create') }}">Nouvel événement</a>
    </div>
    @forelse($events as $event)
        <div class="card" style="margin-bottom: .75rem;">
            <div class="row spread">
                <div>
                    <strong>{{ $event->title }}</strong>
                    <div class="muted">{{ $event->starts_at->format('d/m/Y H:i') }} · {{ $event->location }}@if($event->starts_at->isPast()) · passé @endif</div>
                    @if($event->rejection_reason)<p class="form-error">Motif du refus : {{ $event->rejection_reason }}</p>@endif
                </div>
                <div class="row">
                    <x-status-badge :status="$event->status" />
                    <a class="btn btn--small btn--secondary" href="{{ route('manage.events.edit', $event) }}">Modifier</a>
                </div>
            </div>
        </div>
    @empty
        <div class="empty-state">Aucun événement pour le moment.</div>
    @endforelse
    <div class="mt-2">{{ $events->links() }}</div>
@endsection
