<?php

namespace App\Services;

use App\Models\Ticket;
use Illuminate\Support\Carbon;
use InvalidArgumentException;

class PriorityCalculatorService
{
    /**
     * Faktor pengali terhadap `default_sla_hours` milik kategori berdasarkan tingkat prioritas.
     * - Critical (skor 9): 0.25x SLA kategori (penanganan darurat)
     * - High (skor 6):     0.50x SLA kategori (dipercepat)
     * - Medium (skor 3-4): 1.00x SLA kategori (mengikuti SLA standar kategori)
     * - Low (skor 1-2):    1.50x SLA kategori (kelonggaran prioritas rendah)
     */
    public const SLA_MULTIPLIER_BY_LEVEL = [
        Ticket::PRIORITY_CRITICAL => 0.25,
        Ticket::PRIORITY_HIGH => 0.50,
        Ticket::PRIORITY_MEDIUM => 1.00,
        Ticket::PRIORITY_LOW => 1.50,
    ];

    public const DEFAULT_FALLBACK_SLA_HOURS = 24;

    /**
     * Menghitung skor prioritas, level prioritas, dan batas waktu SLA
     * berdasarkan matriks Dampak (1-3) x Urgensi (1-3) dan SLA default kategori.
     *
     * @return array{
     *     score: int,
     *     level: string,
     *     base_sla_hours: int,
     *     multiplier: float,
     *     sla_hours: int,
     *     sla_deadline_at: Carbon
     * }
     */
    public function calculate(
        int $impact,
        int $urgency,
        ?Carbon $referenceTime = null,
        ?int $categoryDefaultSlaHours = null
    ): array {
        if ($impact < 1 || $impact > 3 || $urgency < 1 || $urgency > 3) {
            throw new InvalidArgumentException('Nilai dampak dan urgensi harus berada di antara 1 sampai 3.');
        }

        $baseSlaHours = ($categoryDefaultSlaHours !== null && $categoryDefaultSlaHours > 0)
            ? $categoryDefaultSlaHours
            : self::DEFAULT_FALLBACK_SLA_HOURS;

        $score = $impact * $urgency;

        $level = match (true) {
            $score >= 9 => Ticket::PRIORITY_CRITICAL,
            $score >= 6 => Ticket::PRIORITY_HIGH,
            $score >= 3 => Ticket::PRIORITY_MEDIUM,
            default => Ticket::PRIORITY_LOW,
        };

        $multiplier = self::SLA_MULTIPLIER_BY_LEVEL[$level];
        $slaHours = max(1, (int) ceil($baseSlaHours * $multiplier));
        $baseTime = ($referenceTime ?? now())->copy();

        return [
            'score' => $score,
            'level' => $level,
            'base_sla_hours' => $baseSlaHours,
            'multiplier' => $multiplier,
            'sla_hours' => $slaHours,
            'sla_deadline_at' => $baseTime->addHours($slaHours),
        ];
    }
}
