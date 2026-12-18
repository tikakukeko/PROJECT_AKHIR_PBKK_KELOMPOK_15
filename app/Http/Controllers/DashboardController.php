<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Ticket;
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

        $priorityTickets = (clone $baseQuery)
            ->with(['category', 'reporter', 'assignee'])
            ->whereIn('status', Ticket::ACTIVE_STATUSES)
            ->orderByDesc('is_escalated')
            ->orderByDesc('priority_score')
            ->orderBy('sla_deadline_at')
            ->limit(8)
            ->get();

        return view('dashboard', [
            'user' => $user,
            'stats' => $stats,
            'priorityTickets' => $priorityTickets,
            'newlyEscalated' => $newlyEscalated,
        ]);
    }
}
