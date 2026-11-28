<div class="post-actions">
    @auth
        <form method="POST" action="{{ route('posts.like', $post) }}">
            @csrf
            <button class="like-btn {{ $post->liked_by_me ? 'is-liked' : '' }}" type="submit" aria-pressed="{{ $post->liked_by_me ? 'true' : 'false' }}">
                <span aria-hidden="true">{{ $post->liked_by_me ? '♥' : '♡' }}</span> J'aime · {{ $post->likes_count }}
            </button>
        </form>
    @else
        <span class="like-btn" title="Connectez-vous pour aimer ce post"><span aria-hidden="true">♡</span> {{ $post->likes_count }}</span>
    @endauth
    <span class="muted">💬 {{ $post->comments->count() }} commentaire{{ $post->comments->count() > 1 ? 's' : '' }}</span>
</div>

<div class="comments">
    @foreach($post->comments as $comment)
        <div class="comment">
            <x-avatar-initials :name="$comment->user->full_name" small />
            <div class="comment__content">
                <div class="comment__head">
                    <strong>{{ $comment->user->full_name }}</strong>
                    <span class="muted">{{ $comment->created_at?->diffForHumans() }}</span>
                    @auth
                        @if($comment->user_id === Auth::id() || Auth::user()->isBde() || Auth::user()->managesClub($post->club))
                            <form method="POST" action="{{ route('comments.destroy', $comment) }}" onsubmit="return confirm('Supprimer ce commentaire ?');">
                                @csrf @method('DELETE')
                                <button class="btn--link comment__delete" type="submit">Supprimer</button>
                            </form>
                        @endif
                    @endauth
                </div>
                <div class="comment__body">{{ $comment->body }}</div>
            </div>
        </div>
    @endforeach

    @auth
        <form method="POST" action="{{ route('posts.comments.store', $post) }}" class="comment-form">
            @csrf
            <input type="text" name="body" placeholder="Écrire un commentaire…" required maxlength="1000" aria-label="Votre commentaire">
            <button class="btn btn--small" type="submit">Publier</button>
        </form>
    @else
        <p class="muted comment-login"><a href="{{ route('login') }}">Connectez-vous</a> pour aimer et commenter.</p>
    @endauth
</div>
