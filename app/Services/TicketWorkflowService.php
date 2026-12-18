<?php

namespace App\Services;

use App\Models\Category;
use App\Models\Ticket;
use App\Models\TicketLog;
use App\Models\TicketResponse;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use LogicException;

class TicketWorkflowService
{
    public function __construct(
        private readonly PriorityCalculatorService $priorityCalculator
    ) {}

    public function createTicket(User $reporter, array $data): Ticket
    {
        return DB::transaction(function () use ($reporter, $data): Ticket {
            $category = Category::findOrFail($data['category_id']);
            $calculated = $this->priorityCalculator->calculate(
                (int) $data['impact'],
                (int) $data['urgency'],
                now(),
                $category->default_sla_hours
            );

            $ticket = Ticket::create([
                'ticket_code' => $this->generateTicketCode(),
                'reporter_id' => $reporter->id,
                'category_id' => $category->id,
                'title' => $data['title'],
                'description' => $data['description'],
                'impact' => (int) $data['impact'],
                'urgency' => (int) $data['urgency'],
                'priority_score' => $calculated['score'],
                'priority_level' => $calculated['level'],
                'status' => Ticket::STATUS_OPEN,
                'sla_deadline_at' => $calculated['sla_deadline_at'],
                'is_escalated' => false,
            ]);

            TicketLog::create([
                'ticket_id' => $ticket->id,
                'actor_id' => $reporter->id,
                'action' => 'created',
                'old_value' => null,
                'new_value' => Ticket::STATUS_OPEN,
                'note' => sprintf(
                    'Tiket dibuat (%s, ref. SLA %d jam). Prioritas %s (skor %d) → target SLA %d jam (%s).',
                    $category->name,
                    $calculated['base_sla_hours'],
                    strtoupper($calculated['level']),
                    $calculated['score'],
                    $calculated['sla_hours'],
                    $calculated['sla_deadline_at']->format('d/m/Y H:i')
                ),
                'created_at' => now(),
            ]);

            return $ticket;
        });
    }

    public function updateOpenTicket(Ticket $ticket, User $actor, array $data): Ticket
    {
        if ($ticket->status !== Ticket::STATUS_OPEN) {
            throw new LogicException('Tiket hanya dapat diubah oleh pelapor selama masih berstatus Lapor.');
        }

        return DB::transaction(function () use ($ticket, $actor, $data): Ticket {
            $category = Category::findOrFail($data['category_id']);
            $calculated = $this->priorityCalculator->calculate(
                (int) $data['impact'],
                (int) $data['urgency'],
                $ticket->created_at,
                $category->default_sla_hours
            );

            $ticket->update([
                'category_id' => $category->id,
                'title' => $data['title'],
                'description' => $data['description'],
                'impact' => (int) $data['impact'],
                'urgency' => (int) $data['urgency'],
                'priority_score' => $calculated['score'],
                'priority_level' => $calculated['level'],
                'sla_deadline_at' => $calculated['sla_deadline_at'],
            ]);

            TicketLog::create([
                'ticket_id' => $ticket->id,
                'actor_id' => $actor->id,
                'action' => 'updated',
                'old_value' => null,
                'new_value' => $calculated['level'],
                'note' => sprintf(
                    'Pelapor memperbarui isi tiket (%s). Prioritas: %s (skor %d), SLA %d jam.',
                    $category->name,
                    strtoupper($calculated['level']),
                    $calculated['score'],
                    $calculated['sla_hours']
                ),
                'created_at' => now(),
            ]);

            return $ticket->refresh();
        });
    }

    public function triageTicket(Ticket $ticket, User $coordinator, array $data): Ticket
    {
        if (! in_array($ticket->status, [Ticket::STATUS_OPEN, Ticket::STATUS_TRIAGED], true)) {
            throw new LogicException('Triase hanya dapat dilakukan pada tiket berstatus Lapor atau Triase Prioritas.');
        }

        return DB::transaction(function () use ($ticket, $coordinator, $data): Ticket {
            $oldStatus = $ticket->status;
            $impact = (int) ($data['impact'] ?? $ticket->impact);
            $urgency = (int) ($data['urgency'] ?? $ticket->urgency);
            $category = Category::findOrFail($data['category_id'] ?? $ticket->category_id);

            $calculated = $this->priorityCalculator->calculate(
                $impact,
                $urgency,
                $ticket->created_at,
                $category->default_sla_hours
            );

            $ticket->update([
                'category_id' => $category->id,
                'assignee_id' => $data['assignee_id'],
                'impact' => $impact,
                'urgency' => $urgency,
                'priority_score' => $calculated['score'],
                'priority_level' => $calculated['level'],
                'sla_deadline_at' => $calculated['sla_deadline_at'],
                'status' => Ticket::STATUS_TRIAGED,
            ]);

            $ticket->load('assignee');
            $assigneeName = $ticket->assignee?->name ?? 'Petugas';
            $note = trim((string) ($data['triage_note'] ?? ''));

            TicketLog::create([
                'ticket_id' => $ticket->id,
                'actor_id' => $coordinator->id,
                'action' => 'triaged',
                'old_value' => $oldStatus,
                'new_value' => Ticket::STATUS_TRIAGED,
                'note' => sprintf(
                    'Triase selesai. Ditugaskan ke %s. Prioritas: %s (skor %d, SLA %d jam berbasis kategori %s).%s',
                    $assigneeName,
                    strtoupper($calculated['level']),
                    $calculated['score'],
                    $calculated['sla_hours'],
                    $category->name,
                    $note !== '' ? ' Catatan: '.$note : ''
                ),
                'created_at' => now(),
            ]);

            return $ticket->refresh();
        });
    }

    public function startProgress(Ticket $ticket, User $actor): Ticket
    {
        if ($ticket->status !== Ticket::STATUS_TRIAGED) {
            throw new LogicException('Tiket hanya dapat mulai ditanggapi setelah tahap Triase Prioritas.');
        }

        return DB::transaction(function () use ($ticket, $actor): Ticket {
            $updates = ['status' => Ticket::STATUS_IN_PROGRESS];
            if ($ticket->assignee_id === null && $actor->isPetugas()) {
                $updates['assignee_id'] = $actor->id;
            }

            $ticket->update($updates);

            TicketLog::create([
                'ticket_id' => $ticket->id,
                'actor_id' => $actor->id,
                'action' => 'status_changed',
                'old_value' => Ticket::STATUS_TRIAGED,
                'new_value' => Ticket::STATUS_IN_PROGRESS,
                'note' => 'Petugas mulai menangani tiket.',
                'created_at' => now(),
            ]);

            return $ticket->refresh();
        });
    }

    public function resolveTicket(Ticket $ticket, User $actor, string $resolutionNote): Ticket
    {
        if (! in_array($ticket->status, [Ticket::STATUS_TRIAGED, Ticket::STATUS_IN_PROGRESS], true)) {
            throw new LogicException('Tiket hanya dapat diselesaikan dari tahap Triase atau Ditanggapi.');
        }

        return DB::transaction(function () use ($ticket, $actor, $resolutionNote): Ticket {
            $oldStatus = $ticket->status;

            $ticket->update([
                'status' => Ticket::STATUS_RESOLVED,
                'resolved_at' => now(),
                'resolution_note' => $resolutionNote,
            ]);

            TicketLog::create([
                'ticket_id' => $ticket->id,
                'actor_id' => $actor->id,
                'action' => 'resolved',
                'old_value' => $oldStatus,
                'new_value' => Ticket::STATUS_RESOLVED,
                'note' => 'Tiket diselesaikan: '.$resolutionNote,
                'created_at' => now(),
            ]);

            return $ticket->refresh();
        });
    }

    public function lockTicket(Ticket $ticket, User $coordinator, ?string $note = null): Ticket
    {
        if ($ticket->status !== Ticket::STATUS_RESOLVED) {
            throw new LogicException('Tiket hanya dapat dikunci setelah berstatus Selesai.');
        }

        return DB::transaction(function () use ($ticket, $coordinator, $note): Ticket {
            $ticket->update([
                'status' => Ticket::STATUS_LOCKED,
                'locked_at' => now(),
            ]);

            TicketLog::create([
                'ticket_id' => $ticket->id,
                'actor_id' => $coordinator->id,
                'action' => 'locked',
                'old_value' => Ticket::STATUS_RESOLVED,
                'new_value' => Ticket::STATUS_LOCKED,
                'note' => $note ? 'Tiket dikunci: '.$note : 'Tiket dikunci oleh koordinator untuk pengarsipan.',
                'created_at' => now(),
            ]);

            return $ticket->refresh();
        });
    }

    public function addResponse(Ticket $ticket, User $author, string $message, bool $isInternalNote = false): TicketResponse
    {
        if ($ticket->isLocked()) {
            throw new LogicException('Tiket sudah terkunci dan tidak dapat menerima tanggapan baru.');
        }

        return DB::transaction(function () use ($ticket, $author, $message, $isInternalNote): TicketResponse {
            if ($ticket->status === Ticket::STATUS_TRIAGED && ($author->isPetugas() || $author->isKoordinator())) {
                $ticket->update(['status' => Ticket::STATUS_IN_PROGRESS]);
                TicketLog::create([
                    'ticket_id' => $ticket->id,
                    'actor_id' => $author->id,
                    'action' => 'status_changed',
                    'old_value' => Ticket::STATUS_TRIAGED,
                    'new_value' => Ticket::STATUS_IN_PROGRESS,
                    'note' => 'Status otomatis berubah ke Ditanggapi saat tanggapan pertama dikirim.',
                    'created_at' => now(),
                ]);
            }

            $response = TicketResponse::create([
                'ticket_id' => $ticket->id,
                'user_id' => $author->id,
                'message' => $message,
                'is_internal_note' => $author->isPelapor() ? false : $isInternalNote,
            ]);

            TicketLog::create([
                'ticket_id' => $ticket->id,
                'actor_id' => $author->id,
                'action' => 'responded',
                'old_value' => null,
                'new_value' => $response->is_internal_note ? 'internal_note' : 'public_reply',
                'note' => $response->is_internal_note
                    ? 'Catatan internal ditambahkan.'
                    : 'Tanggapan dikirim oleh '.$author->name.'.',
                'created_at' => now(),
            ]);

            return $response;
        });
    }

    private function generateTicketCode(): string
    {
        $year = now()->format('Y');
        $prefix = "HD-{$year}-";

        $lastCode = Ticket::query()
            ->where('ticket_code', 'like', $prefix.'%')
            ->orderByDesc('id')
            ->value('ticket_code');

        $nextNumber = 1;
        if (is_string($lastCode) && preg_match('/(\d+)$/', $lastCode, $matches)) {
            $nextNumber = ((int) $matches[1]) + 1;
        }

        return $prefix.str_pad((string) $nextNumber, 4, '0', STR_PAD_LEFT);
    }
}
