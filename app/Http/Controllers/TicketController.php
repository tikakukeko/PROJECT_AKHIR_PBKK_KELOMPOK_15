<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTicketRequest;
use App\Http\Requests\TriageTicketRequest;
use App\Models\Category;
use App\Models\Ticket;
use App\Models\User;
use App\Services\SlaEscalationService;
use App\Services\TicketWorkflowService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;
use LogicException;

class TicketController extends Controller
{
    public function __construct(
        private readonly TicketWorkflowService $workflowService,
        private readonly SlaEscalationService $escalationService
    ) {}

    public function index(Request $request): View
    {
        $this->escalationService->escalateOverdueTickets();

        $user = $request->user();
        $query = Ticket::query()->with(['category', 'reporter', 'assignee']);

        if ($user->isPelapor()) {
            $query->where('reporter_id', $user->id);
        } elseif ($user->isPetugas()) {
            $query->where(function ($q) use ($user): void {
                $q->where('assignee_id', $user->id)
                    ->orWhereNull('assignee_id');
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->string('status'));
        }

        if ($request->filled('priority_level')) {
            $query->where('priority_level', $request->string('priority_level'));
        }

        if ($request->string('escalated')->toString() === '1') {
            $query->where('is_escalated', true);
        }

        if ($request->filled('q')) {
            $keyword = $request->string('q')->trim()->toString();
            $query->where(function ($q) use ($keyword): void {
                $q->where('ticket_code', 'like', "%{$keyword}%")
                    ->orWhere('title', 'like', "%{$keyword}%")
                    ->orWhere('description', 'like', "%{$keyword}%");
            });
        }

        $tickets = $query
            ->orderByDesc('is_escalated')
            ->orderByDesc('priority_score')
            ->orderBy('sla_deadline_at')
            ->paginate(10)
            ->withQueryString();

        return view('tickets.index', [
            'tickets' => $tickets,
            'filters' => $request->only(['status', 'priority_level', 'escalated', 'q']),
        ]);
    }

    public function create(): View
    {
        Gate::authorize('create', Ticket::class);

        $categories = Category::query()
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('tickets.create', compact('categories'));
    }

    public function store(StoreTicketRequest $request): RedirectResponse
    {
        Gate::authorize('create', Ticket::class);

        $ticket = $this->workflowService->createTicket(
            $request->user(),
            $request->validated()
        );

        return redirect()->route('tickets.show', $ticket)
            ->with('success', "Tiket {$ticket->ticket_code} berhasil dibuat dengan prioritas ".strtoupper($ticket->priority_level)." (batas SLA {$ticket->sla_deadline_at->format('d/m/Y H:i')} WIB).");
    }

    public function show(Request $request, Ticket $ticket): View
    {
        $this->escalationService->escalateOverdueTickets();
        $ticket->refresh();

        Gate::authorize('view', $ticket);

        $ticket->load(['category', 'reporter', 'assignee', 'logs.actor']);

        $responsesQuery = $ticket->responses()->with('user');
        if ($request->user()->isPelapor()) {
            $responsesQuery->where('is_internal_note', false);
        }
        $responses = $responsesQuery->get();

        $officers = User::query()
            ->where('role', User::ROLE_PETUGAS)
            ->orderBy('name')
            ->get();

        $categories = Category::query()
            ->orderBy('name')
            ->get();

        return view('tickets.show', compact('ticket', 'responses', 'officers', 'categories'));
    }

    public function edit(Ticket $ticket): View
    {
        Gate::authorize('update', $ticket);

        $categories = Category::query()
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('tickets.edit', compact('ticket', 'categories'));
    }

    public function update(StoreTicketRequest $request, Ticket $ticket): RedirectResponse
    {
        Gate::authorize('update', $ticket);

        try {
            $this->workflowService->updateOpenTicket($ticket, $request->user(), $request->validated());
        } catch (LogicException $e) {
            return redirect()->route('tickets.show', $ticket)->with('error', $e->getMessage());
        }

        return redirect()->route('tickets.show', $ticket)
            ->with('success', "Tiket {$ticket->ticket_code} berhasil diperbarui. Prioritas: ".strtoupper($ticket->fresh()->priority_level)." (SLA {$ticket->fresh()->sla_deadline_at->format('d/m/Y H:i')} WIB).");
    }

    public function destroy(Ticket $ticket): RedirectResponse
    {
        Gate::authorize('delete', $ticket);

        $code = $ticket->ticket_code;
        $ticket->delete();

        return redirect()->route('tickets.index')
            ->with('success', "Tiket {$code} berhasil dihapus.");
    }

    public function triage(TriageTicketRequest $request, Ticket $ticket): RedirectResponse
    {
        Gate::authorize('triage', $ticket);

        try {
            $this->workflowService->triageTicket($ticket, $request->user(), $request->validated());
        } catch (LogicException $e) {
            return redirect()->route('tickets.show', $ticket)->with('error', $e->getMessage());
        }

        $updated = $ticket->fresh(['assignee']);

        return redirect()->route('tickets.show', $ticket)
            ->with('success', "Triase {$updated->ticket_code} berhasil disimpan! Ditugaskan ke {$updated->assignee?->name}, prioritas ".strtoupper($updated->priority_level)." (SLA {$updated->sla_deadline_at->format('d/m/Y H:i')} WIB).");
    }

    public function startProgress(Request $request, Ticket $ticket): RedirectResponse
    {
        Gate::authorize('startProgress', $ticket);

        try {
            $this->workflowService->startProgress($ticket, $request->user());
        } catch (LogicException $e) {
            return redirect()->route('tickets.show', $ticket)->with('error', $e->getMessage());
        }

        return redirect()->route('tickets.show', $ticket)
            ->with('success', 'Status tiket diperbarui menjadi Ditanggapi.');
    }

    public function resolve(Request $request, Ticket $ticket): RedirectResponse
    {
        Gate::authorize('resolve', $ticket);

        $validated = $request->validate([
            'resolution_note' => ['required', 'string', 'min:5', 'max:2000'],
        ], [
            'resolution_note.required' => 'Ringkasan solusi wajib diisi sebelum menyelesaikan tiket.',
            'resolution_note.min' => 'Ringkasan solusi minimal 5 karakter.',
        ]);

        try {
            $this->workflowService->resolveTicket($ticket, $request->user(), $validated['resolution_note']);
        } catch (LogicException $e) {
            return redirect()->route('tickets.show', $ticket)->with('error', $e->getMessage());
        }

        return redirect()->route('tickets.show', $ticket)
            ->with('success', "Tiket {$ticket->ticket_code} berhasil ditandai Selesai. Menunggu verifikasi dan penguncian arsip oleh Koordinator.");
    }

    public function lock(Request $request, Ticket $ticket): RedirectResponse
    {
        Gate::authorize('lock', $ticket);

        $validated = $request->validate([
            'lock_note' => ['nullable', 'string', 'max:500'],
        ]);

        try {
            $this->workflowService->lockTicket($ticket, $request->user(), $validated['lock_note'] ?? null);
        } catch (LogicException $e) {
            return redirect()->route('tickets.show', $ticket)->with('error', $e->getMessage());
        }

        return redirect()->route('tickets.show', $ticket)
            ->with('success', "Tiket {$ticket->ticket_code} telah dikunci (Terkunci) sebagai arsip final dan tidak dapat diubah kembali.");
    }

    public function runEscalation(Request $request): RedirectResponse
    {
        if (! $request->user()->isKoordinator()) {
            abort(403, 'Hanya Koordinator yang dapat menjalankan pemeriksaan eskalasi SLA manual.');
        }

        $count = $this->escalationService->escalateOverdueTickets();

        return back()->with(
            'success',
            $count > 0
                ? "Pemeriksaan SLA selesai: {$count} tiket melewati batas waktu dan telah dieskalasi otomatis."
                : 'Pemeriksaan SLA selesai: tidak ada tiket baru yang melewati batas waktu.'
        );
    }
}
