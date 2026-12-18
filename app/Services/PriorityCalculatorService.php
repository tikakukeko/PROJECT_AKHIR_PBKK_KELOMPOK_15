<?php

namespace App\Services;

use App\Models\Ticket;
use Illuminate\Support\Carbon;
use InvalidArgumentException;

class PriorityCalculatorService
{
    public const SLA_HOURS_BY_LEVEL = [
        Ticket::PRIORITY_LOW => 72,
        Ticket::PRIORITY_MEDIUM => 24,
        Ticket::PRIORITY_HIGH => 8,
        Ticket::PRIORITY_CRITICAL => 2,
    ];

    /**
     * Menghitung skor prioritas, level prioritas, dan batas waktu SLA
     * berdasarkan matriks Dampak (1-3) x Urgensi (1-3).
     *
     * @return array{score: int, level: string, sla_hours: int, sla_deadline_at: Carbon}
     */
    public function calculate(int $impact, int $urgency, ?Carbon $referenceTime = null): array
    {
        if ($impact < 1 || $impact > 3 || $urgency < 1 || $urgency > 3) {
            throw new InvalidArgumentException('Nilai dampak dan urgensi harus berada di antara 1 sampai 3.');
        }

        $score = $impact * $urgency;

        $level = match (true) {
            $score >= 9 => Ticket::PRIORITY_CRITICAL,
            $score >= 6 => Ticket::PRIORITY_HIGH,
            $score >= 3 => Ticket::PRIORITY_MEDIUM,
            default => Ticket::PRIORITY_LOW,
        };

        $slaHours = self::SLA_HOURS_BY_LEVEL[$level];
        $baseTime = ($referenceTime ?? now())->copy();

        return [
            'score' => $score,
            'level' => $level,
            'sla_hours' => $slaHours,
            'sla_deadline_at' => $baseTime->addHours($slaHours),
        ];
    }
}
