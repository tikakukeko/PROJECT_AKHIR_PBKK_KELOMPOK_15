<?php

namespace App\Policies;

use App\Models\Ticket;
use App\Models\User;

class TicketPolicy
{
    public function viewAny(User $user): bool
    {
        return in_array($user->role, [
            User::ROLE_PELAPOR,
            User::ROLE_PETUGAS,
            User::ROLE_KOORDINATOR,
        ], true);
    }

    public function view(User $user, Ticket $ticket): bool
    {
        if ($user->isKoordinator()) {
            return true;
        }

        if ($user->isPetugas()) {
            return $ticket->assignee_id === $user->id || $ticket->assignee_id === null;
        }

        return $ticket->reporter_id === $user->id;
    }

    public function create(User $user): bool
    {
        return $user->isPelapor();
    }

    public function update(User $user, Ticket $ticket): bool
    {
        return $user->isPelapor()
            && $ticket->reporter_id === $user->id
            && $ticket->status === Ticket::STATUS_OPEN;
    }

    public function delete(User $user, Ticket $ticket): bool
    {
        if ($user->isKoordinator()) {
            return ! $ticket->isLocked();
        }

        return $user->isPelapor()
            && $ticket->reporter_id === $user->id
            && $ticket->status === Ticket::STATUS_OPEN;
    }

    public function triage(User $user, Ticket $ticket): bool
    {
        return $user->isKoordinator()
            && in_array($ticket->status, [Ticket::STATUS_OPEN, Ticket::STATUS_TRIAGED], true);
    }

    public function respond(User $user, Ticket $ticket): bool
    {
        if ($ticket->isLocked()) {
            return false;
        }

        if ($user->isKoordinator()) {
            return true;
        }

        if ($user->isPetugas()) {
            return $ticket->assignee_id === $user->id;
        }

        return $ticket->reporter_id === $user->id;
    }

    public function startProgress(User $user, Ticket $ticket): bool
    {
        if ($ticket->status !== Ticket::STATUS_TRIAGED) {
            return false;
        }

        return $user->isKoordinator()
            || ($user->isPetugas() && $ticket->assignee_id === $user->id);
    }

    public function resolve(User $user, Ticket $ticket): bool
    {
        if (! in_array($ticket->status, [Ticket::STATUS_TRIAGED, Ticket::STATUS_IN_PROGRESS], true)) {
            return false;
        }

        return $user->isKoordinator()
            || ($user->isPetugas() && $ticket->assignee_id === $user->id);
    }

    public function lock(User $user, Ticket $ticket): bool
    {
        return $user->isKoordinator() && $ticket->status === Ticket::STATUS_RESOLVED;
    }
}
