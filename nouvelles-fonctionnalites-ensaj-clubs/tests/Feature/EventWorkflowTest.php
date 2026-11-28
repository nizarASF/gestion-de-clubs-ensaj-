<?php

namespace Tests\Feature;

use App\Enums\Role;
use App\Enums\Status;
use App\Models\Event;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EventWorkflowTest extends TestCase
{
    use RefreshDatabase;

    private function eventData(array $overrides = []): array
    {
        return array_merge([
            'title' => 'Atelier secret',
            'description' => 'Description',
            'location' => 'Salle B12',
            'starts_at' => now()->addWeek()->format('Y-m-d\TH:i'),
        ], $overrides);
    }

    public function test_member_event_is_pending_and_hidden_until_bde_approves_it(): void
    {
        $club = $this->club();
        $member = $this->user('member@test.fr', Role::ClubMember, $club);
        $bde = $this->user('bde@test.fr', Role::Bde);

        $this->actingAs($member)->post(route('manage.events.store'), $this->eventData())
            ->assertRedirect(route('manage.events.index'));

        $event = Event::firstOrFail();
        $this->assertSame(Status::Pending, $event->status);
        $this->assertSame($club->id, $event->club_id);
        $this->get(route('events.index'))->assertDontSee('Atelier secret');

        $this->actingAs($bde)->post(route('admin.moderation.approve', ['event', $event->id]))->assertRedirect();

        $this->assertSame(Status::Approved, $event->fresh()->status);
        $this->get(route('events.index'))->assertSee('Atelier secret');
        $this->get(route('clubs.show', $club))->assertSee('Atelier secret');
    }

    public function test_end_date_must_be_after_start_date(): void
    {
        $member = $this->user('member@test.fr', Role::ClubMember, $this->club());

        $this->actingAs($member)->post(route('manage.events.store'), $this->eventData([
            'starts_at' => '2026-12-10T10:00',
            'ends_at' => '2026-12-10T09:00',
        ]))->assertSessionHasErrors('ends_at');

        $this->assertSame(0, Event::count());
    }

    public function test_member_cannot_edit_event_of_another_club_and_student_cannot_create(): void
    {
        $clubA = $this->club('ais');
        $clubB = $this->club('hackademy');
        $memberA = $this->user('a@test.fr', Role::ClubMember, $clubA);
        $memberB = $this->user('b@test.fr', Role::ClubMember, $clubB);
        $student = $this->user('s@test.fr');

        $this->actingAs($memberB)->post(route('manage.events.store'), $this->eventData(['title' => 'Event B']));
        $event = Event::firstOrFail();

        $this->actingAs($memberA)->put(route('manage.events.update', $event), $this->eventData(['title' => 'Pirate']))
            ->assertForbidden();
        $this->assertSame('Event B', $event->fresh()->title);

        $this->actingAs($student)->post(route('manage.events.store'), $this->eventData())->assertForbidden();
    }
}
