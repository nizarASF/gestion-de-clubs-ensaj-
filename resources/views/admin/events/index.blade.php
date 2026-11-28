@extends('layouts.app')
@section('title', 'Événements — Administration')
@section('content')
    <x-breadcrumb :items="[['label' => 'Accueil', 'url' => route('home')], ['label' => 'Administration', 'url' => route('admin.dashboard')], ['label' => 'Événements']]" />
    <div class="page-head"><h1>Tous les événements</h1><a class="btn btn--secondary" href="{{ route('admin.moderation', ['tab' => 'event']) }}">Événements à valider</a></div>
    <div class="table-wrap">
        <table>
            <thead><tr><th>Titre</th><th>Club</th><th>Date</th><th>Lieu</th><th>Statut</th><th></th></tr></thead>
            <tbody>
            @forelse($events as $event)
                <tr>
                    <td>{{ $event->title }}</td>
                    <td>{{ $event->club->name }}</td>
                    <td>{{ $event->starts_at->format('d/m/Y H:i') }}</td>
                    <td>{{ $event->location }}</td>
                    <td><x-status-badge :status="$event->status" /></td>
                    <td>
                        <form method="POST" action="{{ route('admin.events.destroy', $event) }}" onsubmit="return confirm('Supprimer cet événement ?');">
                            @csrf @method('DELETE')
                            <button class="btn btn--small btn--danger" type="submit">Supprimer</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="center muted">Aucun événement.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    {{ $events->links() }}
@endsection
