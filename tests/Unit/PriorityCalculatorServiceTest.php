<?php

namespace Tests\Unit;

use App\Models\Ticket;
use App\Services\PriorityCalculatorService;
use Illuminate\Support\Carbon;
use InvalidArgumentException;
use Tests\TestCase;

class PriorityCalculatorServiceTest extends TestCase
{
    public function test_calculates_all_priority_levels_and_sla_deadlines(): void
    {
        $service = new PriorityCalculatorService();
        $base = Carbon::parse('2026-12-18 08:00:00');

        $low = $service->calculate(1, 2, $base);
        $this->assertSame(2, $low['score']);
        $this->assertSame(Ticket::PRIORITY_LOW, $low['level']);
        $this->assertSame(72, $low['sla_hours']);
        $this->assertTrue($low['sla_deadline_at']->equalTo($base->copy()->addHours(72)));

        $medium = $service->calculate(2, 2, $base);
        $this->assertSame(4, $medium['score']);
        $this->assertSame(Ticket::PRIORITY_MEDIUM, $medium['level']);
        $this->assertSame(24, $medium['sla_hours']);

        $high = $service->calculate(3, 2, $base);
        $this->assertSame(6, $high['score']);
        $this->assertSame(Ticket::PRIORITY_HIGH, $high['level']);
        $this->assertSame(8, $high['sla_hours']);

        $critical = $service->calculate(3, 3, $base);
        $this->assertSame(9, $critical['score']);
        $this->assertSame(Ticket::PRIORITY_CRITICAL, $critical['level']);
        $this->assertSame(2, $critical['sla_hours']);
        $this->assertTrue($critical['sla_deadline_at']->equalTo($base->copy()->addHours(2)));
    }

    public function test_rejects_out_of_range_impact_or_urgency(): void
    {
        $service = new PriorityCalculatorService();

        $this->expectException(InvalidArgumentException::class);
        $service->calculate(4, 2);
    }
}
