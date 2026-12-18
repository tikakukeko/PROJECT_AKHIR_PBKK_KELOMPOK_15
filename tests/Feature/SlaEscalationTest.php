<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Ticket;
use App\Models\User;
use App\Services\SlaEscalationService;
use App\Services\TicketWorkflowService;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class SlaEscalationTest extends TestCase
{
    use RefreshDatabase;

    public function test_active_ticket_past_sla_deadline_is_escalated_and_priority_promoted(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-12-18 08:00:00'));

        $pelapor = User::factory()->pelapor()->create();
        $category = Category::create([
            'name' => 'Jaringan',
            'default_sla_hours' => 4,
            'is_active' => true,
        ]);

        // High ticket (3x2 = skor 6) => 0.50 * 4 jam = 2 jam (10:00:00)
        $ticket = app(TicketWorkflowService::class)->createTicket($pelapor, [
            'category_id' => $category->id,
            'title' => 'Router gedung B sering terputus',
            'description' => 'Koneksi jaringan lokal terputus berkala setiap 15 menit.',
            'impact' => 3,
            'urgency' => 2,
        ]);
        $this->assertSame(Ticket::PRIORITY_HIGH, $ticket->priority_level);

        // 1 menit sebelum batas SLA => belum tereskalasi
        Carbon::setTestNow(Carbon::parse('2026-12-18 09:59:00'));
        $countBefore = app(SlaEscalationService::class)->escalateOverdueTickets();
        $this->assertSame(0, $countBefore);
        $this->assertFalse($ticket->fresh()->is_escalated);

        // 1 menit setelah batas SLA => tereskalasi otomatis + prioritas naik High -> Critical
        Carbon::setTestNow(Carbon::parse('2026-12-18 10:01:00'));
        $this->artisan('tickets:escalate-sla')
            ->assertSuccessful();

        $ticket->refresh();
        $this->assertTrue($ticket->is_escalated);
        $this->assertNotNull($ticket->escalated_at);
        $this->assertSame(Ticket::PRIORITY_CRITICAL, $ticket->priority_level);
        $this->assertSame(9, $ticket->priority_score);
        $this->assertDatabaseHas('ticket_logs', [
            'ticket_id' => $ticket->id,
            'action' => 'escalated',
            'old_value' => Ticket::PRIORITY_HIGH,
            'new_value' => Ticket::PRIORITY_CRITICAL,
        ]);

        Carbon::setTestNow();
    }

    public function test_resolved_and_locked_tickets_are_never_escalated(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-12-18 08:00:00'));

        $pelapor = User::factory()->pelapor()->create();
        $category = Category::create([
            'name' => 'Fasilitas',
            'default_sla_hours' => 4,
            'is_active' => true,
        ]);

        $ticketResolved = app(TicketWorkflowService::class)->createTicket($pelapor, [
            'category_id' => $category->id,
            'title' => 'AC ruang seminar mati',
            'description' => 'Suhu ruangan terlalu panas saat kegiatan berlangsung.',
            'impact' => 3,
            'urgency' => 3,
        ]);
        $ticketResolved->update([
            'status' => Ticket::STATUS_RESOLVED,
            'resolved_at' => Carbon::parse('2026-12-18 08:45:00'),
        ]);

        $ticketLocked = app(TicketWorkflowService::class)->createTicket($pelapor, [
            'category_id' => $category->id,
            'title' => 'Lampu koridor redup',
            'description' => 'Lampu perlu diganti segera.',
            'impact' => 3,
            'urgency' => 3,
        ]);
        $ticketLocked->update([
            'status' => Ticket::STATUS_LOCKED,
            'resolved_at' => Carbon::parse('2026-12-18 08:40:00'),
            'locked_at' => Carbon::parse('2026-12-18 08:50:00'),
        ]);

        Carbon::setTestNow(Carbon::parse('2026-12-18 12:00:00'));
        $count = app(SlaEscalationService::class)->escalateOverdueTickets();

        $this->assertSame(0, $count);
        $this->assertFalse($ticketResolved->fresh()->is_escalated);
        $this->assertFalse($ticketLocked->fresh()->is_escalated);

        Carbon::setTestNow();
    }

    public function test_sla_escalation_command_is_scheduled_every_five_minutes(): void
    {
        $events = app(Schedule::class)->events();

        $matching = collect($events)->first(
            fn ($event) => is_string($event->command) && str_contains($event->command, 'tickets:escalate-sla')
        );

        $this->assertNotNull($matching, 'Command tickets:escalate-sla harus terdaftar pada Laravel Scheduler.');
        $this->assertSame('*/5 * * * *', $matching->expression);
    }
}
