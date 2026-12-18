<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Ticket;
use App\Models\User;
use App\Services\TicketWorkflowService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthAndRoleAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_login_with_valid_credentials(): void
    {
        $user = User::factory()->pelapor()->create([
            'email' => 'pelapor.uji@contoh.local',
            'password' => Hash::make('password123'),
        ]);

        $response = $this->post(route('login.attempt'), [
            'email' => 'pelapor.uji@contoh.local',
            'password' => 'password123',
        ]);

        $response->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($user);
    }

    public function test_login_is_rejected_with_wrong_password(): void
    {
        User::factory()->pelapor()->create([
            'email' => 'pelapor.uji@contoh.local',
            'password' => Hash::make('password123'),
        ]);

        $response = $this->from(route('login'))->post(route('login.attempt'), [
            'email' => 'pelapor.uji@contoh.local',
            'password' => 'salah-banget',
        ]);

        $response->assertRedirect(route('login'));
        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_user_can_register_as_pelapor_only(): void
    {
        $response = $this->post(route('register.store'), [
            'name' => 'Mahasiswa Simulasi',
            'email' => 'mhs.simulasi@contoh.local',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'role' => User::ROLE_KOORDINATOR, // mencoba spoof role
        ]);

        $response->assertRedirect(route('dashboard'));
        $this->assertDatabaseHas('users', [
            'email' => 'mhs.simulasi@contoh.local',
            'role' => User::ROLE_PELAPOR,
        ]);
    }

    public function test_pelapor_cannot_access_category_management(): void
    {
        $pelapor = User::factory()->pelapor()->create();

        $this->actingAs($pelapor)
            ->get(route('categories.index'))
            ->assertForbidden();

        $this->actingAs($pelapor)
            ->post(route('categories.store'), [
                'name' => 'Kategori Ilegal',
                'default_sla_hours' => 12,
            ])
            ->assertForbidden();
    }

    public function test_pelapor_cannot_view_edit_or_delete_another_pelapors_ticket(): void
    {
        $pelaporA = User::factory()->pelapor()->create();
        $pelaporB = User::factory()->pelapor()->create();
        $category = Category::create([
            'name' => 'Jaringan',
            'default_sla_hours' => 8,
            'is_active' => true,
        ]);

        $ticketB = app(TicketWorkflowService::class)->createTicket($pelaporB, [
            'category_id' => $category->id,
            'title' => 'Gangguan jaringan ruang B',
            'description' => 'Koneksi internet terputus sejak pagi hari.',
            'impact' => 2,
            'urgency' => 2,
        ]);

        $this->actingAs($pelaporA)->get(route('tickets.show', $ticketB))->assertForbidden();
        $this->actingAs($pelaporA)->get(route('tickets.edit', $ticketB))->assertForbidden();
        $this->actingAs($pelaporA)->delete(route('tickets.destroy', $ticketB))->assertForbidden();
    }

    public function test_petugas_cannot_handle_ticket_assigned_to_another_petugas(): void
    {
        $pelapor = User::factory()->pelapor()->create();
        $petugas1 = User::factory()->petugas()->create();
        $petugas2 = User::factory()->petugas()->create();
        $category = Category::create([
            'name' => 'Fasilitas',
            'default_sla_hours' => 24,
            'is_active' => true,
        ]);

        $ticket = app(TicketWorkflowService::class)->createTicket($pelapor, [
            'category_id' => $category->id,
            'title' => 'Proyektor lab tidak menyala',
            'description' => 'Lampu indikator proyektor berkedip merah terus-menerus.',
            'impact' => 2,
            'urgency' => 2,
        ]);
        $ticket->update([
            'assignee_id' => $petugas1->id,
            'status' => Ticket::STATUS_IN_PROGRESS,
        ]);

        $this->actingAs($petugas2)->get(route('tickets.show', $ticket))->assertForbidden();
        $this->actingAs($petugas2)
            ->post(route('tickets.responses.store', $ticket), ['message' => 'Menyela tiket petugas lain'])
            ->assertForbidden();
        $this->actingAs($petugas2)
            ->post(route('tickets.resolve', $ticket), ['resolution_note' => 'Diselesaikan secara tidak sah'])
            ->assertForbidden();
    }

    public function test_koordinator_can_crud_categories(): void
    {
        $koordinator = User::factory()->koordinator()->create();

        $this->actingAs($koordinator)
            ->post(route('categories.store'), [
                'name' => 'Layanan Cloud Kampus',
                'description' => 'Permintaan akun server praktikum',
                'default_sla_hours' => 12,
                'is_active' => 1,
            ])
            ->assertRedirect(route('categories.index'));

        $category = Category::where('name', 'Layanan Cloud Kampus')->firstOrFail();

        $this->actingAs($koordinator)
            ->put(route('categories.update', $category), [
                'name' => 'Layanan Cloud & Server',
                'description' => 'Diperbarui',
                'default_sla_hours' => 6,
                'is_active' => 1,
            ])
            ->assertRedirect(route('categories.index'));

        $this->assertDatabaseHas('categories', [
            'id' => $category->id,
            'name' => 'Layanan Cloud & Server',
            'default_sla_hours' => 6,
        ]);

        $this->actingAs($koordinator)
            ->delete(route('categories.destroy', $category))
            ->assertRedirect(route('categories.index'));

        $this->assertDatabaseMissing('categories', ['id' => $category->id]);
    }
}
