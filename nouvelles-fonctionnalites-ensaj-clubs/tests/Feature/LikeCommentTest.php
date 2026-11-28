<?php

namespace Tests\Feature;

use App\Enums\Role;
use App\Enums\Status;
use App\Models\Comment;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LikeCommentTest extends TestCase
{
    use RefreshDatabase;

    public function test_like_is_toggled_and_counted_once_per_user(): void
    {
        $club = $this->club();
        $member = $this->user('member@test.fr', Role::ClubMember, $club);
        $student = $this->user('student@test.fr');
        $post = $this->createPost($club, $member, Status::Approved, 'Post public');

        $this->actingAs($student)->post(route('posts.like', $post))->assertRedirect();
        $this->assertSame(1, $post->likes()->count());

        $this->actingAs($student)->post(route('posts.like', $post));
        $this->assertSame(0, $post->likes()->count());
    }

    public function test_cannot_like_or_comment_unpublished_post_and_guest_is_redirected(): void
    {
        $club = $this->club();
        $member = $this->user('member@test.fr', Role::ClubMember, $club);
        $student = $this->user('student@test.fr');
        $draft = $this->createPost($club, $member, Status::Draft, 'Brouillon');
        $public = $this->createPost($club, $member, Status::Approved, 'Public');

        $this->actingAs($student)->post(route('posts.like', $draft))->assertNotFound();
        $this->actingAs($student)->post(route('posts.comments.store', $draft), ['body' => 'Hey'])->assertNotFound();

        auth()->logout();
        $this->post(route('posts.comments.store', $public), ['body' => 'Hey'])->assertRedirect(route('login'));
        $this->assertSame(0, Comment::count());
    }

    public function test_comment_is_shown_and_only_author_or_bde_can_delete_it(): void
    {
        $club = $this->club();
        $member = $this->user('member@test.fr', Role::ClubMember, $club);
        $student = $this->user('student@test.fr');
        $other = $this->user('other@test.fr');
        $bde = $this->user('bde@test.fr', Role::Bde);
        $post = $this->createPost($club, $member, Status::Approved, 'Post public');

        $this->actingAs($student)->post(route('posts.comments.store', $post), ['body' => 'Très bonne idée'])->assertRedirect();
        $this->get(route('clubs.show', $club))->assertSee('Très bonne idée');
        $this->assertSame(1, $member->unreadNotifications()->count());

        $comment = Comment::firstOrFail();
        $this->actingAs($other)->delete(route('comments.destroy', $comment))->assertForbidden();
        $this->actingAs($bde)->delete(route('comments.destroy', $comment))->assertRedirect();
        $this->assertSame(0, Comment::count());
    }
}
