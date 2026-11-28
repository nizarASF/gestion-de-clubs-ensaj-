@extends('layouts.app')
@section('title', $club->name . ' — Ensaj Clubs')
@section('content')
    <x-breadcrumb :items="[['label' => 'Accueil', 'url' => route('home')], ['label' => $club->name]]" />

    <section class="card">
        <div class="row">
            @if($club->logo_path)
                <img src="{{ Storage::disk('public')->url($club->logo_path) }}" alt="Logo de {{ $club->name }}" style="width: 90px; height: 90px; object-fit: contain;">
            @else
                <img src="{{ asset('images/club-default.svg') }}" alt="Logo par défaut" style="width: 90px; height: 90px;">
            @endif
            <div>
                <h1>Introduction de {{ $club->name }}</h1>
                <p class="muted">{{ $club->short_description }}</p>
            </div>
        </div>
        <div class="mt-2">{!! nl2br(e($club->description)) !!}</div>
        <div class="membership-box">
            <span class="badge badge--info">👥 {{ $membersCount }} adhérent{{ $membersCount > 1 ? 's' : '' }}</span>
            @guest
                <a class="btn btn--small" href="{{ route('login') }}">Se connecter pour rejoindre le club</a>
            @endguest
            @auth
                @if(Auth::user()->managesClub($club))
                    <a class="btn btn--small btn--secondary" href="{{ route('manage.memberships.index') }}">Gérer les adhésions</a>
                @elseif(! Auth::user()->isBde())
                    @if($membership && $membership->status === \App\Enums\Status::Approved)
                        <span class="badge badge--approved">✔ Vous êtes adhérent</span>
                        <form method="POST" action="{{ route('memberships.destroy', $club) }}" onsubmit="return confirm('Quitter ce club ?');">
                            @csrf @method('DELETE')
                            <button class="btn btn--small btn--secondary" type="submit">Quitter le club</button>
                        </form>
                    @elseif($membership && $membership->status === \App\Enums\Status::Pending)
                        <span class="badge badge--pending">Demande en attente</span>
                        <form method="POST" action="{{ route('memberships.destroy', $club) }}">
                            @csrf @method('DELETE')
                            <button class="btn btn--small btn--secondary" type="submit">Annuler ma demande</button>
                        </form>
                    @else
                        @if($membership && $membership->status === \App\Enums\Status::Rejected)
                            <span class="badge badge--rejected">Demande refusée{{ $membership->rejection_reason ? ' : ' . $membership->rejection_reason : '' }}</span>
                        @endif
                        <details class="join-details">
                            <summary class="btn btn--small btn--accent">Rejoindre le club</summary>
                            <form method="POST" action="{{ route('memberships.store', $club) }}" class="form-grid mt-1">
                                @csrf
                                <div class="form-row">
                                    <label for="motivation">Pourquoi voulez-vous rejoindre {{ $club->name }} ? (facultatif)</label>
                                    <textarea id="motivation" name="motivation" maxlength="1000" style="min-height: 80px;">{{ old('motivation') }}</textarea>
                                    @error('motivation')<p class="form-error">{{ $message }}</p>@enderror
                                </div>
                                <div><button class="btn btn--small" type="submit">Envoyer ma demande</button></div>
                            </form>
                        </details>
                    @endif
                @endif
            @endauth
        </div>
    </section>

    @if($events->isNotEmpty())
        <section class="section" id="evenements">
            <div class="section-head"><h2>Prochains événements</h2><a href="{{ route('events.index') }}">Voir tout l'agenda →</a></div>
            <div class="grid grid-events">
                @foreach($events as $event)
                    <x-event-card :event="$event" :show-club="false" />
                @endforeach
            </div>
        </section>
    @endif

    @if($media->isNotEmpty())
        <section class="section" id="galerie">
            <div class="section-head"><h2>Réels / vidéos</h2><span class="muted">{{ $media->count() }} média(s)</span></div>
            <div class="thumb-grid" id="gallery-grid">
                @foreach($media as $item)
                    <div class="thumb">
                        @if($item->type === \App\Enums\MediaType::Photo && $item->thumbnail_path)
                            <button class="thumb-button" type="button" data-lightbox-src="{{ Storage::disk('public')->url($item->path) }}" aria-label="Agrandir {{ $item->title ?: 'la photo' }}">
                                <img src="{{ Storage::disk('public')->url($item->thumbnail_path) }}" alt="{{ $item->title ?: 'Photo du club' }}" loading="lazy">
                            </button>
                        @elseif($item->type === \App\Enums\MediaType::Video)
                            <video controls preload="metadata" src="{{ Storage::disk('public')->url($item->path) }}" aria-label="{{ $item->title ?: 'Vidéo du club' }}"></video>
                        @else
                            <img src="{{ Storage::disk('public')->url($item->path) }}" alt="{{ $item->title ?: 'Photo du club' }}" loading="lazy">
                        @endif
                        @if($item->title)<div class="thumb__label">{{ $item->title }}</div>@endif
                    </div>
                @endforeach
            </div>
        </section>
    @endif

    <section class="section" id="posts">
        <div class="section-head"><h2>Actualités</h2></div>
        @forelse($posts as $post)
            <article class="post-card" id="post-{{ $post->id }}">
                <h3>{{ $post->title }}</h3>
                <div class="post-card__meta">Par {{ $post->author->full_name }} · {{ $post->published_at?->format('d/m/Y H:i') }}</div>
                <div>{!! nl2br(e($post->body)) !!}</div>
                @if($post->images->isNotEmpty())
                    <div class="post-images {{ $post->images->count() === 1 ? 'post-images--single' : '' }}">
                        @foreach($post->images as $image)
                            <button class="post-image-btn" type="button" data-lightbox-src="{{ Storage::disk('public')->url($image->path) }}" aria-label="Agrandir l'image du post">
                                <img src="{{ Storage::disk('public')->url($image->path) }}" alt="Image du post {{ $post->title }}" loading="lazy">
                            </button>
                        @endforeach
                    </div>
                @endif
                @include('public.clubs._post-interactions', ['post' => $post])
            </article>
        @empty
            <div class="empty-state">Aucune actualité publiée pour ce club.</div>
        @endforelse
        {{ $posts->links() }}
    </section>

    <div class="card row" style="justify-content: center; gap: 1rem;">
        <a class="btn" href="{{ route('conversations.contact', $club) }}">Contacter le club</a>
        <a class="btn btn--secondary" href="{{ route('clubs.team', $club) }}">Meet the Team</a>
    </div>
@endsection
@push('scripts')
    <script src="{{ asset('js/gallery.js') }}" defer></script>
@endpush
