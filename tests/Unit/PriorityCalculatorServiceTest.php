<?php

namespace Tests\Unit;

use App\Models\Ticket;
use App\Services\PriorityCalculatorService;
use Illuminate\Support\Carbon;
use InvalidArgumentException;
use Tests\TestCase;

class PriorityCalculatorServiceTest extends TestCase
{
    public function test_calculates_priority_and_sla_based_on_category_default_hours(): void
    {
        $service = new PriorityCalculatorService();
        $base = Carbon::parse('2026-12-18 08:00:00');

        // Kategori dengan SLA dasar 24 jam
        $low = $service->calculate(1, 2, $base, 24);
        $this->assertSame(2, $low['score']);
        $this->assertSame(Ticket::PRIORITY_LOW, $low['level']);
        $this->assertSame(36, $low['sla_hours']); // 24 * 1.5
        $this->assertTrue($low['sla_deadline_at']->equalTo($base->copy()->addHours(36)));

        $medium = $service->calculate(2, 2, $base, 24);
        $this->assertSame(4, $medium['score']);
        $this->assertSame(Ticket::PRIORITY_MEDIUM, $medium['level']);
        $this->assertSame(24, $medium['sla_hours']); // 24 * 1.0

        $high = $service->calculate(3, 2, $base, 8);
        $this->assertSame(6, $high['score']);
        $this->assertSame(Ticket::PRIORITY_HIGH, $high['level']);
        $this->assertSame(4, $high['sla_hours']); // 8 * 0.5

        $critical = $service->calculate(3, 3, $base, 4);
        $this->assertSame(9, $critical['score']);
        $this->assertSame(Ticket::PRIORITY_CRITICAL, $critical['level']);
        $this->assertSame(1, $critical['sla_hours']); // 4 * 0.25 = 1 jam (minimum 1)
        $this->assertTrue($critical['sla_deadline_at']->equalTo($base->copy()->addHour()));
    }

    public function test_rejects_out_of_range_impact_or_urgency(): void
    {
        $service = new PriorityCalculatorService();

        $this->expectException(InvalidArgumentException::class);
        $service->calculate(4, 2, null, 24);
    }
}
