<?php

namespace App\Services;

use App\Models\Ticket;
use App\Models\TicketLog;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class SlaEscalationService
{
    /**
     * Memeriksa tiket aktif yang telah melewati sla_deadline_at dan melakukan
     * eskalasi otomatis secara deterministik.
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
                $ticket->update([
                    'is_escalated' => true,
                    'escalated_at' => $now,
                ]);

                TicketLog::create([
                    'ticket_id' => $ticket->id,
                    'actor_id' => null,
                    'action' => 'escalated',
                    'old_value' => 'normal',
                    'new_value' => 'escalated',
                    'note' => sprintf(
                        'Eskalasi otomatis sistem: melewati batas SLA (%s).',
                        $ticket->sla_deadline_at->format('d/m/Y H:i')
                    ),
                    'created_at' => $now,
                ]);

                $escalatedCount++;
            }
        });

        return $escalatedCount;
    }
}
