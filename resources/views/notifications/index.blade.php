{{-- Ensaj Clubs — Notifications · Liste --}}@extends('layouts.app')
@section('title', 'Notifications — Ensaj Clubs')
@section('content')
    <x-breadcrumb :items="[['label' => 'Accueil', 'url' => route('home')], ['label' => 'Notifications']]" />
    <div class="page-head"><h1>Notifications</h1></div>
    <div class="stack">
        @forelse($notifications as $notification)
            <form method="POST" action="{{ route('notifications.read', $notification->id) }}">
                @csrf
                <button type="submit" class="card @if(!$notification->read_at) alert--success @endif" style="width:100%; text-align:left; cursor:pointer; font:inherit;">
                    <strong>{{ $notification->data['message'] ?? 'Notification' }}</strong>
                    <div class="muted">{{ $notification->created_at?->format('d/m/Y H:i') }} @if($notification->read_at) · Lue @endif</div>
                </button>
            </form>
        @empty
            <div class="empty-state">Aucune notification pour le moment.</div>
        @endforelse
    </div>
    <div class="mt-2">{{ $notifications->links() }}</div>
@endsection
