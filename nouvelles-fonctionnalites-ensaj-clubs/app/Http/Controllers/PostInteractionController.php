<?php

namespace App\Http\Controllers;

use App\Enums\Status;
use App\Http\Requests\CommentRequest;
use App\Models\Comment;
use App\Models\Post;
use App\Notifications\InfoNotification;
use Illuminate\Http\Request;

/** Likes et commentaires : uniquement sur les posts publiés d'un club actif. */
class PostInteractionController extends Controller
{
    public function toggleLike(Request $request, Post $post)
    {
        $this->ensurePublic($post);
        $user = $request->user();

        $like = $post->likes()->where('user_id', $user->id)->first();
        if ($like) {
            $like->delete();
        } else {
            $like = $post->likes()->make();
            $like->user_id = $user->id;
            $like->save();
        }

        return $this->backToPost($post);
    }

    public function storeComment(CommentRequest $request, Post $post)
    {
        $this->ensurePublic($post);
        $user = $request->user();

        $comment = $post->comments()->make(['body' => $request->validated('body')]);
        $comment->user_id = $user->id;
        $comment->save();

        // L'auteur du post est prévenu (sauf s'il commente lui-même).
        if ($post->author && $post->author_id !== $user->id) {
            $post->author->notify(new InfoNotification(
                "{$user->full_name} a commenté votre post « {$post->title} ».",
                route('clubs.show', $post->club) . '#post-' . $post->id
            ));
        }

        return $this->backToPost($post)->with('status', 'Commentaire publié.');
    }

    public function destroyComment(Request $request, Comment $comment)
    {
        $user = $request->user();
        // L'auteur du commentaire, un membre du club concerné ou le BDE peuvent le supprimer.
        abort_unless(
            $comment->user_id === $user->id || $user->isBde() || $user->managesClub($comment->post->club),
            403
        );
        $post = $comment->post;
        $comment->delete();

        return $this->backToPost($post)->with('status', 'Commentaire supprimé.');
    }

    private function ensurePublic(Post $post): void
    {
        abort_unless($post->status === Status::Approved && $post->club?->is_active, 404);
    }

    private function backToPost(Post $post)
    {
        return redirect()->to(route('clubs.show', $post->club) . '#post-' . $post->id);
    }
}
