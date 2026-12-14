<?php

namespace App\Services;

use App\Models\Ticket;
use DomainException;

class TicketTransitionService
{
    private const ALLOWED = [
        'open' => ['in_progress'],
        'in_progress' => ['resolved'],
        'resolved' => [],
    ];

    public function transition(Ticket $ticket, string $nextStatus): Ticket
    {
        if (! in_array($nextStatus, self::ALLOWED[$ticket->status] ?? [], true)) {
            throw new DomainException("Cannot transition a {$ticket->status} ticket to {$nextStatus}.");
        }

        $ticket->update(['status' => $nextStatus]);

        return $ticket->fresh();
    }
}
