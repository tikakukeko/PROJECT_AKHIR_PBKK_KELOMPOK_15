<?php

namespace App\Services;

use App\Models\Ticket;
use App\Models\TicketLog;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class SlaEscalationService
{
    /**
     * Pemetaan kenaikan tingkat prioritas 1 tingkat ketika tiket melewati SLA.
     */
    private const PRIORITY_ESCALATION_MAP = [
        Ticket::PRIORITY_LOW => ['level' => Ticket::PRIORITY_MEDIUM, 'min_score' => 3],
        Ticket::PRIORITY_MEDIUM => ['level' => Ticket::PRIORITY_HIGH, 'min_score' => 6],
        Ticket::PRIORITY_HIGH => ['level' => Ticket::PRIORITY_CRITICAL, 'min_score' => 9],
        Ticket::PRIORITY_CRITICAL => ['level' => Ticket::PRIORITY_CRITICAL, 'min_score' => 9],
    ];

    /**
     * Memeriksa tiket aktif yang telah melewati sla_deadline_at, menandai eskalasi,
     * menaikkan prioritas satu tingkat (hingga maksimal Critical), dan mencatat audit log.
     * Tiket berstatus Selesai (resolved) atau Terkunci (locked) tidak ikut dieskalasi.
     */
    public function escalateOverdueTickets(?Carbon $asOf = null): int
    {
        $now = $asOf ?? now();

        $overdueTickets = Ticket::query()
            ->whereIn('status', Ticket::ACTIVE_STATUSES)
            ->where('is_escalated', false)
            ->where('sla_deadline_at', '<', $now)
            ->get();

        if ($overdueTickets->isEmpty()) {
            return 0;
        }

        $escalatedCount = 0;

        DB::transaction(function () use ($overdueTickets, $now, &$escalatedCount): void {
            foreach ($overdueTickets as $ticket) {
                $oldPriority = $ticket->priority_level;
                $promoted = self::PRIORITY_ESCALATION_MAP[$oldPriority] ?? [
                    'level' => Ticket::PRIORITY_CRITICAL,
                    'min_score' => 9,
                ];

                $newPriority = $promoted['level'];
                $newScore = max((int) $ticket->priority_score, $promoted['min_score']);

                $ticket->update([
                    'is_escalated' => true,
                    'escalated_at' => $now,
                    'priority_level' => $newPriority,
                    'priority_score' => $newScore,
                ]);

                $priorityNote = $oldPriority !== $newPriority
                    ? sprintf(' Prioritas dinaikkan otomatis dari %s ke %s (skor %d).', strtoupper($oldPriority), strtoupper($newPriority), $newScore)
                    : ' Prioritas tetap pada tingkat tertinggi (CRITICAL).';

                TicketLog::create([
                    'ticket_id' => $ticket->id,
                    'actor_id' => null,
                    'action' => 'escalated',
                    'old_value' => $oldPriority,
                    'new_value' => $newPriority,
                    'note' => sprintf(
                        'Eskalasi otomatis sistem: melewati batas SLA (%s).%s',
                        $ticket->sla_deadline_at->format('d/m/Y H:i'),
                        $priorityNote
                    ),
                    'created_at' => $now,
                ]);

                $escalatedCount++;
            }
        });

        return $escalatedCount;
    }
}
