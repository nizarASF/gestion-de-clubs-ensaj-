@extends('layouts.app')
@section('title', 'Modifier l\'événement — Ensaj Clubs')
@section('content')
    <x-breadcrumb :items="[['label' => 'Accueil', 'url' => route('home')], ['label' => 'Espace membre', 'url' => route('manage.dashboard')], ['label' => 'Événements', 'url' => route('manage.events.index')], ['label' => 'Modifier']]" />
    <div class="page-head"><h1>Modifier l'événement</h1><x-status-badge :status="$event->status" /></div>
    @if($event->rejection_reason)<div class="alert alert--danger">Motif du refus : {{ $event->rejection_reason }}. Modifiez l'événement pour le renvoyer au BDE.</div>@endif
    <div class="card" style="max-width: 720px;">
        <form method="POST" action="{{ route('manage.events.update', $event) }}" class="form-grid">
            @csrf @method('PUT')
            @include('manage.events._form', ['event' => $event])
            <div class="form-actions">
                <button class="btn" type="submit">Enregistrer</button>
                <a class="btn btn--secondary" href="{{ route('manage.events.index') }}">Annuler</a>
            </div>
        </form>
    </div>
@endsection
