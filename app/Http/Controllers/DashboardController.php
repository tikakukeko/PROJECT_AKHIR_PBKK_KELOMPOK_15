<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Ticket;
use App\Models\TicketLog;
use App\Services\SlaEscalationService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(
        private readonly SlaEscalationService $escalationService
    ) {}

    public function index(Request $request): View
    {
        $newlyEscalated = $this->escalationService->escalateOverdueTickets();
        $user = $request->user();

        $baseQuery = Ticket::query();
        if ($user->isPelapor()) {
            $baseQuery->where('reporter_id', $user->id);
        } elseif ($user->isPetugas()) {
            $baseQuery->where(function ($q) use ($user): void {
                $q->where('assignee_id', $user->id)
                    ->orWhereNull('assignee_id');
            });
        }

        $stats = [
            'total' => (clone $baseQuery)->count(),
            'open' => (clone $baseQuery)->where('status', Ticket::STATUS_OPEN)->count(),
            'triaged' => (clone $baseQuery)->where('status', Ticket::STATUS_TRIAGED)->count(),
            'in_progress' => (clone $baseQuery)->where('status', Ticket::STATUS_IN_PROGRESS)->count(),
            'resolved' => (clone $baseQuery)->where('status', Ticket::STATUS_RESOLVED)->count(),
            'locked' => (clone $baseQuery)->where('status', Ticket::STATUS_LOCKED)->count(),
            'escalated' => (clone $baseQuery)->where('is_escalated', true)->whereIn('status', Ticket::ACTIVE_STATUSES)->count(),
            'categories' => Category::query()->where('is_active', true)->count(),
        ];

        $doneCount = $stats['resolved'] + $stats['locked'];
        $stats['completion_rate'] = $stats['total'] > 0
            ? (int) round(($doneCount / $stats['total']) * 100)
            : 0;

        $onTimeCount = (clone $baseQuery)->where('is_escalated', false)->count();
        $stats['sla_compliance_rate'] = $stats['total'] > 0
            ? (int) round(($onTimeCount / $stats['total']) * 100)
            : 100;

        $priorityTickets = (clone $baseQuery)
            ->with(['category', 'reporter', 'assignee'])
            ->withCount('responses')
            ->whereIn('status', Ticket::ACTIVE_STATUSES)
            ->orderByDesc('is_escalated')
            ->orderByDesc('priority_score')
            ->orderBy('sla_deadline_at')
            ->limit(6)
            ->get();

        $featuredTicket = $priorityTickets->first()
            ?? (clone $baseQuery)->with(['category', 'reporter', 'assignee'])->latest()->first();

        $upcomingSlaTickets = (clone $baseQuery)
            ->with(['category', 'assignee'])
            ->whereIn('status', Ticket::ACTIVE_STATUSES)
            ->orderBy('sla_deadline_at')
            ->limit(3)
            ->get();

        $visibleTicketIds = (clone $baseQuery)->pluck('id');
        $recentLogs = TicketLog::query()
            ->with(['ticket', 'actor'])
            ->whereIn('ticket_id', $visibleTicketIds)
            ->orderByDesc('created_at')
            ->limit(3)
            ->get();

        $today = now();
        $startOfWeek = $today->copy()->startOfWeek();
        $weekDays = [];
        for ($i = 0; $i < 7; $i++) {
            $day = $startOfWeek->copy()->addDays($i);
            $weekDays[] = [
                'label' => $day->locale('id')->isoFormat('ddd'),
                'number' => $day->format('j'),
                'is_today' => $day->isSameDay($today),
            ];
        }

        return view('dashboard', [
            'user' => $user,
            'stats' => $stats,
            'priorityTickets' => $priorityTickets,
            'featuredTicket' => $featuredTicket,
            'upcomingSlaTickets' => $upcomingSlaTickets,
            'recentLogs' => $recentLogs,
            'weekDays' => $weekDays,
            'currentMonthLabel' => $today->locale('id')->isoFormat('MMMM YYYY'),
            'newlyEscalated' => $newlyEscalated,
        ]);
    }
}
