<?php

namespace App\Console\Commands;

use App\Services\SlaEscalationService;
use Illuminate\Console\Command;

class EscalateOverdueTickets extends Command
{
    protected $signature = 'tickets:escalate-sla';

    protected $description = 'Memeriksa tiket aktif yang melewati batas SLA dan melakukan eskalasi otomatis';

    public function handle(SlaEscalationService $escalationService): int
    {
        $count = $escalationService->escalateOverdueTickets();

        $this->info("Pemeriksaan SLA selesai. Tiket baru yang dieskalasi: {$count}.");

        return self::SUCCESS;
    }
}
