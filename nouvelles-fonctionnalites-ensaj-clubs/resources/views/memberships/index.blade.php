@extends('layouts.app')
@section('title', 'Mes clubs — Ensaj Clubs')
@section('content')
    <x-breadcrumb :items="[['label' => 'Accueil', 'url' => route('home')], ['label' => 'Mes clubs']]" />
    <div class="page-head"><h1>Mes clubs</h1><a class="btn btn--secondary" href="{{ route('home') }}#nos-clubs">Découvrir d'autres clubs</a></div>
    @forelse($memberships as $membership)
        <div class="card" style="margin-bottom: .75rem;">
            <div class="row spread">
                <div>
                    <a href="{{ route('clubs.show', $membership->club) }}"><strong>{{ $membership->club->name }}</strong></a>
                    <div class="muted">Demande envoyée le {{ $membership->created_at?->format('d/m/Y') }}@if($membership->decided_at) · décision le {{ $membership->decided_at->format('d/m/Y') }}@endif</div>
                    @if($membership->rejection_reason)<p class="form-error">Motif du refus : {{ $membership->rejection_reason }}</p>@endif
                </div>
                <div class="row">
                    @if($membership->status === \App\Enums\Status::Approved)
                        <span class="badge badge--approved">Adhérent</span>
                    @else
                        <x-status-badge :status="$membership->status" />
                    @endif
                    @if($membership->status !== \App\Enums\Status::Rejected)
                        <form method="POST" action="{{ route('memberships.destroy', $membership->club) }}" onsubmit="return confirm('Confirmer ?');">
                            @csrf @method('DELETE')
                            <button class="btn btn--small btn--secondary" type="submit">{{ $membership->status === \App\Enums\Status::Approved ? 'Quitter' : 'Annuler' }}</button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    @empty
        <div class="empty-state">Vous n'avez rejoint aucun club. Ouvrez la page d'un club et cliquez sur « Rejoindre le club ».</div>
    @endforelse
@endsection
