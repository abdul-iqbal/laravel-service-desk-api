<?php

namespace Tests\Feature;

use App\Models\Ticket;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TicketApiTest extends TestCase
{
    use RefreshDatabase;

    private const HEADERS = ['X-API-Key' => 'test-api-key'];

    public function test_api_requires_a_key(): void
    {
        $this->getJson('/api/v1/tickets')->assertUnauthorized();
    }

    public function test_ticket_is_created_in_open_state(): void
    {
        $this->postJson('/api/v1/tickets', $this->payload(), self::HEADERS)
            ->assertCreated()
            ->assertJsonPath('data.status', 'open')
            ->assertJsonPath('data.priority', 'high');
    }

    public function test_invalid_email_and_priority_are_rejected(): void
    {
        $this->postJson('/api/v1/tickets', $this->payload([
            'requester_email' => 'not-an-email',
            'priority' => 'critical',
        ]), self::HEADERS)
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['requester_email', 'priority']);
    }

    public function test_ticket_must_follow_allowed_status_transitions(): void
    {
        $ticket = Ticket::create($this->payload());

        $this->postJson("/api/v1/tickets/{$ticket->id}/transition", ['status' => 'resolved'], self::HEADERS)
            ->assertConflict();

        $this->postJson("/api/v1/tickets/{$ticket->id}/transition", ['status' => 'in_progress'], self::HEADERS)
            ->assertOk()
            ->assertJsonPath('data.status', 'in_progress');

        $this->postJson("/api/v1/tickets/{$ticket->id}/transition", ['status' => 'resolved'], self::HEADERS)
            ->assertOk()
            ->assertJsonPath('data.status', 'resolved');
    }

    public function test_ticket_list_supports_status_and_priority_filters(): void
    {
        Ticket::create($this->payload());
        Ticket::create($this->payload(['requester_email' => 'other@example.com', 'priority' => 'low']));

        $this->getJson('/api/v1/tickets?status=open&priority=high', self::HEADERS)
            ->assertOk()
            ->assertJsonCount(1, 'data');
    }

    private function payload(array $overrides = []): array
    {
        return array_merge([
            'subject' => 'Client cannot access the portal',
            'description' => 'Synthetic support request for the public showcase.',
            'requester_email' => 'client@example.com',
            'priority' => 'high',
        ], $overrides);
    }
}
