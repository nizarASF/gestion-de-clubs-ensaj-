<?php

namespace Tests\Feature;

use App\Enums\Role;
use App\Enums\Status;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SearchTest extends TestCase
{
    use RefreshDatabase;

    public function test_search_finds_clubs_and_published_posts_only(): void
    {
        $club = $this->club('hackademy');
        $member = $this->user('member@test.fr', Role::ClubMember, $club);
        $this->createPost($club, $member, Status::Approved, 'Tournoi Robotique publié');
        $this->createPost($club, $member, Status::Pending, 'Robotique brouillon caché');

        $this->get(route('search', ['q' => 'robotique']))
            ->assertOk()
            ->assertSee('Tournoi Robotique publié')
            ->assertDontSee('Robotique brouillon caché');

        $this->get(route('search', ['q' => 'Hackademy']))->assertSee('Hackademy');
    }

    public function test_short_query_and_wildcards_return_no_results(): void
    {
        $club = $this->club();
        $member = $this->user('member@test.fr', Role::ClubMember, $club);
        $this->createPost($club, $member, Status::Approved, 'Un post');

        $this->get(route('search', ['q' => 'a']))->assertOk()->assertSee('au moins 2 caractères');
        // « %% » ne doit pas être interprété comme un joker SQL.
        $this->get(route('search', ['q' => '%%']))->assertOk()->assertSee('Aucun résultat');
    }
}
