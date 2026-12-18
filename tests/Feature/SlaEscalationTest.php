<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Ticket;
use App\Models\User;
use App\Services\SlaEscalationService;
use App\Services\TicketWorkflowService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class SlaEscalationTest extends TestCase
{
    use RefreshDatabase;

    public function test_active_ticket_past_sla_deadline_is_escalated_automatically(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-12-18 08:00:00'));

        $pelapor = User::factory()->pelapor()->create();
        $category = Category::create([
            'name' => 'Jaringan',
            'default_sla_hours' => 4,
            'is_active' => true,
        ]);

        // Critical ticket => SLA 2 jam (10:00:00)
        $ticket = app(TicketWorkflowService::class)->createTicket($pelapor, [
            'category_id' => $category->id,
            'title' => 'Router inti mati total',
            'description' => 'Seluruh gedung tidak dapat terhubung ke jaringan lokal.',
            'impact' => 3,
            'urgency' => 3,
        ]);

        // 1 menit sebelum batas SLA => belum tereskalasi
        Carbon::setTestNow(Carbon::parse('2026-12-18 09:59:00'));
        $countBefore = app(SlaEscalationService::class)->escalateOverdueTickets();
        $this->assertSame(0, $countBefore);
        $this->assertFalse($ticket->fresh()->is_escalated);

        // 1 menit setelah batas SLA => tereskalasi otomatis via Artisan command
        Carbon::setTestNow(Carbon::parse('2026-12-18 10:01:00'));
        $this->artisan('tickets:escalate-sla')
            ->assertSuccessful();

        $ticket->refresh();
        $this->assertTrue($ticket->is_escalated);
        $this->assertNotNull($ticket->escalated_at);
        $this->assertDatabaseHas('ticket_logs', [
            'ticket_id' => $ticket->id,
            'action' => 'escalated',
        ]);

        Carbon::setTestNow();
    }

    public function test_resolved_and_locked_tickets_are_never_escalated(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-12-18 08:00:00'));

        $pelapor = User::factory()->pelapor()->create();
        $category = Category::create([
            'name' => 'Fasilitas',
            'default_sla_hours' => 8,
            'is_active' => true,
        ]);

        $ticket = app(TicketWorkflowService::class)->createTicket($pelapor, [
            'category_id' => $category->id,
            'title' => 'AC ruang seminar mati',
            'description' => 'Suhu ruangan terlalu panas saat kegiatan berlangsung.',
            'impact' => 3,
            'urgency' => 3,
        ]);

        $ticket->update([
            'status' => Ticket::STATUS_RESOLVED,
            'resolved_at' => Carbon::parse('2026-12-18 09:00:00'),
        ]);

        // Melewati batas SLA (10:00) namun status sudah Selesai
        Carbon::setTestNow(Carbon::parse('2026-12-18 12:00:00'));
        $count = app(SlaEscalationService::class)->escalateOverdueTickets();

        $this->assertSame(0, $count);
        $this->assertFalse($ticket->fresh()->is_escalated);

        Carbon::setTestNow();
    }
}
