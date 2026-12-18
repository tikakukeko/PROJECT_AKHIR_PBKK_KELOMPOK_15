<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTicketResponseRequest;
use App\Models\Ticket;
use App\Services\TicketWorkflowService;
use Illuminate\Http\RedirectResponse;
use LogicException;

class TicketResponseController extends Controller
{
    public function __construct(
        private readonly TicketWorkflowService $workflowService
    ) {}

    public function store(StoreTicketResponseRequest $request, Ticket $ticket): RedirectResponse
    {
        try {
            $this->workflowService->addResponse(
                $ticket,
                $request->user(),
                $request->validated('message'),
                $request->boolean('is_internal_note', false)
            );
        } catch (LogicException $e) {
            return redirect()->route('tickets.show', $ticket)->with('error', $e->getMessage());
        }

        return redirect()->route('tickets.show', $ticket)
            ->with('success', 'Tanggapan berhasil dikirim.');
    }
}
