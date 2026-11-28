<?php

namespace App\Policies;

use App\Models\Event;
use App\Models\User;

class EventPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isClubMember() || $user->isBde();
    }

    public function create(User $user): bool
    {
        return $user->isClubMember();
    }

    /** Un membre modifie les événements de son club uniquement. */
    public function update(User $user, Event $event): bool
    {
        return $user->isClubMember() && $user->club_id === $event->club_id;
    }
}
