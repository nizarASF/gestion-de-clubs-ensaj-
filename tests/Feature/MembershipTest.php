<?php

namespace Tests\Feature;

use App\Enums\Role;
use App\Enums\Status;
use App\Models\ClubMembership;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MembershipTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_requests_membership_and_club_member_accepts_it(): void
    {
        $club = $this->club();
        $manager = $this->user('manager@test.fr', Role::ClubMember, $club);
        $student = $this->user('student@test.fr');

        $this->actingAs($student)->post(route('memberships.store', $club), ['motivation' => 'Motivé'])->assertRedirect();
        $membership = ClubMembership::firstOrFail();
        $this->assertSame(Status::Pending, $membership->status);
        $this->assertSame(1, $manager->unreadNotifications()->count());

        // Une deuxième demande n'est pas dupliquée.
        $this->actingAs($student)->post(route('memberships.store', $club));
        $this->assertSame(1, ClubMembership::count());

        $this->actingAs($manager)->post(route('manage.memberships.approve', $membership->id))->assertRedirect();
        $this->assertSame(Status::Approved, $membership->fresh()->status);
        $this->assertSame(1, $student->unreadNotifications()->count());
        $this->get(route('clubs.show', $club))->assertSee('1 adhérent');
    }

    public function test_member_of_another_club_cannot_decide_and_bde_cannot_join(): void
    {
        $clubA = $this->club('ais');
        $clubB = $this->club('hackademy');
        $managerB = $this->user('b@test.fr', Role::ClubMember, $clubB);
        $student = $this->user('student@test.fr');
        $bde = $this->user('bde@test.fr', Role::Bde);

        $this->actingAs($student)->post(route('memberships.store', $clubA));
        $membership = ClubMembership::firstOrFail();

        $this->actingAs($managerB)->post(route('manage.memberships.approve', $membership->id))->assertForbidden();
        $this->assertSame(Status::Pending, $membership->fresh()->status);

        $this->actingAs($bde)->post(route('memberships.store', $clubA))->assertForbidden();
    }

    public function test_rejected_request_can_be_sent_again(): void
    {
        $club = $this->club();
        $manager = $this->user('manager@test.fr', Role::ClubMember, $club);
        $student = $this->user('student@test.fr');

        $this->actingAs($student)->post(route('memberships.store', $club));
        $membership = ClubMembership::firstOrFail();
        $this->actingAs($manager)->post(route('manage.memberships.reject', $membership->id), ['rejection_reason' => 'Complet']);
        $this->assertSame(Status::Rejected, $membership->fresh()->status);

        $this->actingAs($student)->post(route('memberships.store', $club));
        $this->assertSame(Status::Pending, $membership->fresh()->status);
        $this->assertNull($membership->fresh()->rejection_reason);
    }
}
