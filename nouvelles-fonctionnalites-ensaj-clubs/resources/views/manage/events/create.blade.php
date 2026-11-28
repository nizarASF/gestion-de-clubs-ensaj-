@extends('layouts.app')
@section('title', 'Nouvel événement — Ensaj Clubs')
@section('content')
    <x-breadcrumb :items="[['label' => 'Accueil', 'url' => route('home')], ['label' => 'Espace membre', 'url' => route('manage.dashboard')], ['label' => 'Événements', 'url' => route('manage.events.index')], ['label' => 'Nouvel événement']]" />
    <h1>Nouvel événement</h1>
    <div class="card" style="max-width: 720px;">
        <form method="POST" action="{{ route('manage.events.store') }}" class="form-grid">
            @csrf
            @include('manage.events._form', ['event' => new \App\Models\Event()])
            <div class="form-actions"><button class="btn" type="submit">Envoyer au BDE</button></div>
        </form>
    </div>
@endsection
