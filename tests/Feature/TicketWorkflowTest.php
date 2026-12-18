<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Ticket;
use App\Models\User;
use App\Services\TicketWorkflowService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class TicketWorkflowTest extends TestCase
{
    use RefreshDatabase;

    private Category $category;

    protected function setUp(): void
    {
        parent::setUp();

        $this->category = Category::create([
            'name' => 'Sistem Informasi',
            'description' => 'Gangguan aplikasi web',
            'default_sla_hours' => 8,
            'is_active' => true,
        ]);
    }

    public function test_pelapor_can_create_ticket_with_category_based_sla_and_auto_priority(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-12-18 08:00:00'));

        $pelapor = User::factory()->pelapor()->create();

        $response = $this->actingAs($pelapor)->post(route('tickets.store'), [
            'category_id' => $this->category->id, // default_sla_hours = 8
            'title' => 'Server KRS tidak merespons',
            'description' => 'Halaman KRS terus loading lebih dari 5 menit untuk seluruh mahasiswa.',
            'impact' => 3,
            'urgency' => 3, // Critical => 0.25 * 8 jam = 2 jam
        ]);

        $ticket = Ticket::firstOrFail();
        $response->assertRedirect(route('tickets.show', $ticket));

        $this->assertSame(9, $ticket->priority_score);
        $this->assertSame(Ticket::PRIORITY_CRITICAL, $ticket->priority_level);
        $this->assertSame(Ticket::STATUS_OPEN, $ticket->status);
        $this->assertTrue($ticket->sla_deadline_at->equalTo(Carbon::parse('2026-12-18 10:00:00')));
        $this->assertDatabaseHas('ticket_logs', [
            'ticket_id' => $ticket->id,
            'action' => 'created',
        ]);

        Carbon::setTestNow();
    }

    public function test_ticket_creation_rejects_invalid_input(): void
    {
        $pelapor = User::factory()->pelapor()->create();

        $response = $this->actingAs($pelapor)->post(route('tickets.store'), [
            'category_id' => $this->category->id,
            'title' => '',
            'description' => 'pendek',
            'impact' => 99,
            'urgency' => 0,
        ]);

        $response->assertSessionHasErrors(['title', 'description', 'impact', 'urgency']);
        $this->assertDatabaseCount('tickets', 0);
    }

    public function test_complete_ticket_lifecycle_from_open_to_locked(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-12-18 08:00:00'));

        $pelapor = User::factory()->pelapor()->create();
        $petugas = User::factory()->petugas()->create();
        $koordinator = User::factory()->koordinator()->create();

        $categoryFast = Category::create([
            'name' => 'Server Kritis',
            'default_sla_hours' => 4,
            'is_active' => true,
        ]);

        // 1. Lapor
        $ticket = app(TicketWorkflowService::class)->createTicket($pelapor, [
            'category_id' => $this->category->id,
            'title' => 'Kendala login portal akademik',
            'description' => 'Muncul pesan kesalahan sesi kedaluwarsa berulang kali.',
            'impact' => 2,
            'urgency' => 3,
        ]);
        $this->assertSame(Ticket::STATUS_OPEN, $ticket->status);

        // 2. Triase Prioritas (Koordinator mengganti kategori -> SLA dihitung ulang berbasis kategori baru)
        $this->actingAs($koordinator)
            ->post(route('tickets.triage', $ticket), [
                'category_id' => $categoryFast->id, // 4 jam * 0.50 (High) = 2 jam -> 10:00
                'assignee_id' => $petugas->id,
                'impact' => 2,
                'urgency' => 3,
                'triage_note' => 'Segera periksa layanan autentikasi.',
            ])
            ->assertRedirect(route('tickets.show', $ticket));

        $ticket->refresh();
        $this->assertSame(Ticket::STATUS_TRIAGED, $ticket->status);
        $this->assertSame($petugas->id, $ticket->assignee_id);
        $this->assertTrue($ticket->sla_deadline_at->equalTo(Carbon::parse('2026-12-18 10:00:00')));

        // Pelapor tidak boleh lagi mengedit tiket setelah status Triase
        $this->actingAs($pelapor)
            ->get(route('tickets.edit', $ticket))
            ->assertForbidden();

        // 3. Tanggapi (Petugas mengirim tanggapan -> otomatis in_progress)
        $this->actingAs($petugas)
            ->post(route('tickets.responses.store', $ticket), [
                'message' => 'Cache sesi telah dibersihkan, mohon dicoba kembali.',
                'is_internal_note' => false,
            ])
            ->assertRedirect(route('tickets.show', $ticket));

        $ticket->refresh();
        $this->assertSame(Ticket::STATUS_IN_PROGRESS, $ticket->status);

        // 4. Selesai (Petugas)
        $this->actingAs($petugas)
            ->post(route('tickets.resolve', $ticket), [
                'resolution_note' => 'Konfigurasi session driver diperbaiki dan login kembali normal.',
            ])
            ->assertRedirect(route('tickets.show', $ticket));

        $ticket->refresh();
        $this->assertSame(Ticket::STATUS_RESOLVED, $ticket->status);
        $this->assertNotNull($ticket->resolved_at);

        // 5. Terkunci (Koordinator)
        $this->actingAs($koordinator)
            ->post(route('tickets.lock', $ticket), [
                'lock_note' => 'Terverifikasi selesai dan diarsipkan.',
            ])
            ->assertRedirect(route('tickets.show', $ticket));

        $ticket->refresh();
        $this->assertSame(Ticket::STATUS_LOCKED, $ticket->status);
        $this->assertNotNull($ticket->locked_at);

        // 6. Kasus batas: Tiket terkunci menolak tanggapan baru dari Pelapor maupun Petugas (403)
        $this->actingAs($pelapor)
            ->post(route('tickets.responses.store', $ticket), [
                'message' => 'Pelapor mencoba membalas tiket terkunci.',
            ])
            ->assertForbidden();

        $this->actingAs($petugas)
            ->post(route('tickets.responses.store', $ticket), [
                'message' => 'Petugas mencoba membalas tiket terkunci.',
            ])
            ->assertForbidden();

        Carbon::setTestNow();
    }

    public function test_petugas_cannot_triage_or_lock_ticket(): void
    {
        $pelapor = User::factory()->pelapor()->create();
        $petugas = User::factory()->petugas()->create();

        $ticket = app(TicketWorkflowService::class)->createTicket($pelapor, [
            'category_id' => $this->category->id,
            'title' => 'Gangguan printer ruang admin',
            'description' => 'Printer tidak menarik kertas saat mencetak.',
            'impact' => 1,
            'urgency' => 2,
        ]);

        $this->actingAs($petugas)
            ->post(route('tickets.triage', $ticket), [
                'category_id' => $this->category->id,
                'assignee_id' => $petugas->id,
                'impact' => 1,
                'urgency' => 2,
            ])
            ->assertForbidden();

        $ticket->update(['status' => Ticket::STATUS_RESOLVED, 'assignee_id' => $petugas->id]);

        $this->actingAs($petugas)
            ->post(route('tickets.lock', $ticket))
            ->assertForbidden();
    }

    public function test_internal_notes_are_hidden_from_pelapor(): void
    {
        $pelapor = User::factory()->pelapor()->create();
        $petugas = User::factory()->petugas()->create();

        $ticket = app(TicketWorkflowService::class)->createTicket($pelapor, [
            'category_id' => $this->category->id,
            'title' => 'Akses database lambat',
            'description' => 'Query laporan memakan waktu terlalu lama.',
            'impact' => 2,
            'urgency' => 2,
        ]);
        $ticket->update(['assignee_id' => $petugas->id, 'status' => Ticket::STATUS_IN_PROGRESS]);

        app(TicketWorkflowService::class)->addResponse($ticket, $petugas, 'Catatan rahasia tim teknis', true);
        app(TicketWorkflowService::class)->addResponse($ticket, $petugas, 'Pesan publik untuk pelapor', false);

        $this->actingAs($pelapor)
            ->get(route('tickets.show', $ticket))
            ->assertOk()
            ->assertSee('Pesan publik untuk pelapor')
            ->assertDontSee('Catatan rahasia tim teknis');
    }
}
