@extends('layouts.app')
@section('title', 'Adhésions — Ensaj Clubs')
@section('content')
    <x-breadcrumb :items="[['label' => 'Accueil', 'url' => route('home')], ['label' => 'Espace membre', 'url' => route('manage.dashboard')], ['label' => 'Adhésions']]" />
    <div class="page-head"><h1>Adhésions — {{ $club->name }}</h1></div>

    <nav class="tabs" aria-label="Onglets des adhésions">
        <a class="@if($tab === 'pending') is-active @endif" href="{{ route('manage.memberships.index') }}">Demandes <span class="badge badge--pending">{{ $counts['pending'] }}</span></a>
        <a class="@if($tab === 'approved') is-active @endif" href="{{ route('manage.memberships.index', ['tab' => 'approved']) }}">Adhérents <span class="badge badge--approved">{{ $counts['approved'] }}</span></a>
    </nav>

    @forelse($memberships as $membership)
        <div class="card" style="margin-bottom: .75rem;">
            <div class="row spread">
                <div class="row">
                    <x-avatar-initials :name="$membership->user->full_name" small />
                    <div>
                        <strong>{{ $membership->user->full_name }}</strong>
                        <div class="muted">{{ $membership->user->email }} · {{ $membership->user->field_of_study?->label() ?? '' }} · {{ $tab === 'pending' ? 'demandé' : 'accepté' }} le {{ ($membership->decided_at ?? $membership->created_at)?->format('d/m/Y') }}</div>
                    </div>
                </div>
                @if($tab === 'approved')
                    <form method="POST" action="{{ route('manage.memberships.destroy', $membership->id) }}" onsubmit="return confirm('Retirer cet adhérent ?');">
                        @csrf @method('DELETE')
                        <button class="btn btn--small btn--secondary" type="submit">Retirer</button>
                    </form>
                @endif
            </div>
            @if($membership->motivation)<p class="mt-1 motivation">« {{ $membership->motivation }} »</p>@endif
            @if($tab === 'pending')
                <div class="row mt-1">
                    <form method="POST" action="{{ route('manage.memberships.approve', $membership->id) }}">
                        @csrf
                        <button class="btn btn--small" type="submit">Accepter</button>
                    </form>
                    <form method="POST" action="{{ route('manage.memberships.reject', $membership->id) }}" class="row" style="flex: 1;">
                        @csrf
                        <input type="text" name="rejection_reason" placeholder="Motif du refus (facultatif)" maxlength="1000" class="inline-input">
                        <button class="btn btn--small btn--danger" type="submit">Refuser</button>
                    </form>
                </div>
            @endif
        </div>
    @empty
        <div class="empty-state">{{ $tab === 'pending' ? 'Aucune demande en attente.' : 'Aucun adhérent pour le moment.' }}</div>
    @endforelse
    <div class="mt-2">{{ $memberships->links() }}</div>
@endsection
