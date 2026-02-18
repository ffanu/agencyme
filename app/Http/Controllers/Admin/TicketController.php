<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Client;
use App\Models\Project;
use App\Models\Ticket;
use App\Models\TicketMessage;
use App\Models\User;
use App\Support\ActivityLog;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TicketController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        return view('admin.tickets.index', [
            'tickets' => Ticket::with(['client', 'project'])->latest('last_reply_at')->latest()->paginate(15),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('admin.tickets.create', [
            'clients' => Client::orderBy('name')->get(),
            'projects' => Project::with('client')->orderBy('name')->get(),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'client_id' => ['required', 'exists:clients,id'],
            'project_id' => ['nullable', 'exists:projects,id'],
            'subject' => ['required', 'string', 'max:255'],
            'priority' => ['required', 'integer', 'min:1', 'max:3'],
            'message' => ['required', 'string'],
        ]);

        if (! empty($data['project_id'])) {
            $projectClientId = Project::whereKey($data['project_id'])->value('client_id');
            if ((int) $projectClientId !== (int) $data['client_id']) {
                return back()
                    ->withErrors(['project_id' => 'Selected project does not belong to the selected client.'])
                    ->withInput();
            }
        }

        $ticket = DB::transaction(function () use ($data, $request): Ticket {
            $ticket = Ticket::create([
                'client_id' => $data['client_id'],
                'project_id' => $data['project_id'] ?? null,
                'created_by_user_id' => $request->user()->id,
                'subject' => $data['subject'],
                'status' => 'open',
                'priority' => (int) $data['priority'],
                'last_reply_at' => now(),
            ]);

            TicketMessage::create([
                'ticket_id' => $ticket->id,
                'user_id' => $request->user()->id,
                'message' => $data['message'],
            ]);

            return $ticket;
        });

        ActivityLog::add('ticket.created', $ticket);

        return redirect()
            ->route('admin.tickets.show', $ticket)
            ->with('success', 'Ticket created.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Ticket $ticket): View
    {
        $ticket->load([
            'client',
            'project',
            'messages.user',
            'assignedTo',
            'comments.user',
        ]);

        return view('admin.tickets.show', [
            'ticket' => $ticket,
            'staffUsers' => User::whereIn('role', ['admin', 'staff'])->orderBy('name')->get(),
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Ticket $ticket): RedirectResponse
    {
        return redirect()->route('admin.tickets.show', $ticket);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Ticket $ticket): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', 'in:open,pending,closed'],
            'assigned_to_user_id' => ['nullable', 'exists:users,id'],
        ]);

        $ticket->update([
            'status' => $data['status'],
            'assigned_to_user_id' => $data['assigned_to_user_id'] ?? null,
        ]);

        ActivityLog::add('ticket.updated', $ticket);

        return redirect()
            ->route('admin.tickets.show', $ticket)
            ->with('success', 'Ticket updated.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Ticket $ticket): RedirectResponse
    {
        $ticket->delete();

        ActivityLog::add('ticket.deleted');

        return redirect()
            ->route('admin.tickets.index')
            ->with('success', 'Ticket deleted.');
    }
}
