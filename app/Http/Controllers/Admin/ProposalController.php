<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Client;
use App\Models\Invoice;
use App\Models\InvoiceLine;
use App\Models\Proposal;
use App\Models\ProposalLine;
use App\Models\Project;
use App\Models\User;
use App\Notifications\ProposalSentNotification;
use App\Support\ActivityLog;
use App\Support\Numbering;
use App\Support\Settings;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;

class ProposalController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        return view('admin.proposals.index', [
            'proposals' => Proposal::with(['client', 'project'])->latest()->paginate(15),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('admin.proposals.create', [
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
            'number' => ['nullable', 'string', 'max:50', 'unique:proposals,number'],
            'status' => ['required', 'in:draft,sent'],
            'issued_date' => ['nullable', 'date'],
            'valid_until' => ['nullable', 'date'],
            'tax' => ['nullable', 'numeric', 'min:0'],
            'notes' => ['nullable', 'string'],
            'lines' => ['required', 'array', 'min:1'],
            'lines.*.description' => ['required', 'string', 'max:255'],
            'lines.*.quantity' => ['required', 'integer', 'min:1'],
            'lines.*.unit_price' => ['required', 'numeric', 'min:0'],
        ]);

        if (! empty($data['project_id'])) {
            $projectClientId = Project::whereKey($data['project_id'])->value('client_id');
            if ((int) $projectClientId !== (int) $data['client_id']) {
                return back()
                    ->withErrors(['project_id' => 'Selected project does not belong to the selected client.'])
                    ->withInput();
            }
        }

        $issued = $data['issued_date'] ?? now()->toDateString();
        $validUntil = $data['valid_until'] ?? now()->addDays(14)->toDateString();
        $taxCents = (int) round(((float) ($data['tax'] ?? 0)) * 100);

        $lines = $data['lines'];
        unset($data['lines'], $data['tax']);

        $data['issued_date'] = $issued;
        $data['valid_until'] = $validUntil;
        $data['currency_code'] = 'USD';
        $data['created_by_user_id'] = $request->user()->id;

        $prefix = (string) Settings::get('proposals.prefix', 'PRO-');
        $pad = Settings::getInt('proposals.padding', 5);
        $data['number'] = $data['number'] ?: Numbering::next('proposals', 'number', $prefix, $pad);

        $now = now();
        $data['sent_at'] = $data['status'] === 'sent' ? $now : null;

        $proposal = DB::transaction(function () use ($data, $lines, $taxCents): Proposal {
            $subtotalCents = 0;

            foreach ($lines as $line) {
                $subtotalCents += (int) $line['quantity'] * (int) round(((float) $line['unit_price']) * 100);
            }

            $proposal = Proposal::create([
                ...$data,
                'subtotal_cents' => $subtotalCents,
                'tax_cents' => $taxCents,
                'total_cents' => $subtotalCents + $taxCents,
            ]);

            $position = 1;
            foreach ($lines as $line) {
                $unitCents = (int) round(((float) $line['unit_price']) * 100);
                $qty = (int) $line['quantity'];

                ProposalLine::create([
                    'proposal_id' => $proposal->id,
                    'position' => $position++,
                    'description' => $line['description'],
                    'quantity' => $qty,
                    'unit_price_cents' => $unitCents,
                    'line_total_cents' => $qty * $unitCents,
                ]);
            }

            return $proposal;
        });

        ActivityLog::add('proposal.created', $proposal);

        if ($proposal->status === 'sent') {
            $this->notifyClientProposalSent($proposal);
        }

        return redirect()
            ->route('admin.proposals.show', $proposal)
            ->with('success', 'Proposal created.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Proposal $proposal): View
    {
        $proposal->load(['client', 'project', 'lines', 'invoice', 'comments.user']);

        return view('admin.proposals.show', [
            'proposal' => $proposal,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Proposal $proposal): View
    {
        $proposal->load(['lines']);

        return view('admin.proposals.edit', [
            'proposal' => $proposal,
            'clients' => Client::orderBy('name')->get(),
            'projects' => Project::with('client')->orderBy('name')->get(),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Proposal $proposal): RedirectResponse
    {
        $wasSent = $proposal->sent_at !== null;

        $data = $request->validate([
            'client_id' => ['required', 'exists:clients,id'],
            'project_id' => ['nullable', 'exists:projects,id'],
            'number' => ['required', 'string', 'max:50', 'unique:proposals,number,'.$proposal->id],
            'status' => ['required', 'in:draft,sent,accepted,declined'],
            'issued_date' => ['nullable', 'date'],
            'valid_until' => ['nullable', 'date'],
            'tax' => ['nullable', 'numeric', 'min:0'],
            'notes' => ['nullable', 'string'],
            'lines' => ['required', 'array', 'min:1'],
            'lines.*.description' => ['required', 'string', 'max:255'],
            'lines.*.quantity' => ['required', 'integer', 'min:1'],
            'lines.*.unit_price' => ['required', 'numeric', 'min:0'],
        ]);

        if (! empty($data['project_id'])) {
            $projectClientId = Project::whereKey($data['project_id'])->value('client_id');
            if ((int) $projectClientId !== (int) $data['client_id']) {
                return back()
                    ->withErrors(['project_id' => 'Selected project does not belong to the selected client.'])
                    ->withInput();
            }
        }

        $issued = $data['issued_date'] ?? now()->toDateString();
        $validUntil = $data['valid_until'] ?? now()->addDays(14)->toDateString();
        $taxCents = (int) round(((float) ($data['tax'] ?? 0)) * 100);

        $lines = $data['lines'];
        unset($data['lines'], $data['tax']);

        $data['issued_date'] = $issued;
        $data['valid_until'] = $validUntil;
        $data['currency_code'] = 'USD';

        $now = now();
        $data['sent_at'] = $data['status'] === 'sent' || $data['status'] === 'accepted' || $data['status'] === 'declined'
            ? ($proposal->sent_at ?? $now)
            : null;
        $data['accepted_at'] = $data['status'] === 'accepted' ? ($proposal->accepted_at ?? $now) : null;
        $data['declined_at'] = $data['status'] === 'declined' ? ($proposal->declined_at ?? $now) : null;

        DB::transaction(function () use ($proposal, $data, $lines, $taxCents): void {
            $subtotalCents = 0;

            foreach ($lines as $line) {
                $subtotalCents += (int) $line['quantity'] * (int) round(((float) $line['unit_price']) * 100);
            }

            $proposal->update([
                ...$data,
                'subtotal_cents' => $subtotalCents,
                'tax_cents' => $taxCents,
                'total_cents' => $subtotalCents + $taxCents,
            ]);

            $proposal->lines()->delete();

            $position = 1;
            foreach ($lines as $line) {
                $unitCents = (int) round(((float) $line['unit_price']) * 100);
                $qty = (int) $line['quantity'];

                $proposal->lines()->create([
                    'position' => $position++,
                    'description' => $line['description'],
                    'quantity' => $qty,
                    'unit_price_cents' => $unitCents,
                    'line_total_cents' => $qty * $unitCents,
                ]);
            }
        });

        ActivityLog::add('proposal.updated', $proposal);

        if (! $wasSent && $proposal->sent_at !== null && $proposal->status === 'sent') {
            $this->notifyClientProposalSent($proposal);
        }

        return redirect()
            ->route('admin.proposals.show', $proposal)
            ->with('success', 'Proposal updated.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Proposal $proposal): RedirectResponse
    {
        $proposal->delete();

        ActivityLog::add('proposal.deleted');

        return redirect()
            ->route('admin.proposals.index')
            ->with('success', 'Proposal deleted.');
    }

    public function markSent(Proposal $proposal): RedirectResponse
    {
        if ($proposal->status === 'accepted' || $proposal->status === 'declined') {
            return redirect()
                ->route('admin.proposals.show', $proposal)
                ->with('success', 'Proposal is already decided.');
        }

        $wasSent = $proposal->sent_at !== null;

        $proposal->update([
            'status' => 'sent',
            'sent_at' => $proposal->sent_at ?? now(),
        ]);

        ActivityLog::add('proposal.sent', $proposal);

        if (! $wasSent) {
            $this->notifyClientProposalSent($proposal);
        }

        return redirect()
            ->route('admin.proposals.show', $proposal)
            ->with('success', 'Proposal marked as sent.');
    }

    public function convertToInvoice(Request $request, Proposal $proposal): RedirectResponse
    {
        $proposal->load(['client', 'project', 'lines']);

        $existing = Invoice::query()->where('proposal_id', $proposal->id)->first();
        if ($existing) {
            return redirect()
                ->route('admin.invoices.show', $existing)
                ->with('success', 'Invoice already exists for this proposal.');
        }

        if (! in_array((string) $proposal->status, ['sent', 'accepted'], true)) {
            return redirect()
                ->route('admin.proposals.show', $proposal)
                ->with('success', 'Only sent/accepted proposals can be converted to an invoice.');
        }

        $issued = now()->toDateString();
        $dueDays = Settings::getInt('invoices.due_days', 14);
        $due = now()->addDays($dueDays)->toDateString();

        $prefix = (string) Settings::get('invoices.prefix', 'INV-');
        $pad = Settings::getInt('invoices.padding', 5);
        $invoiceNumber = Numbering::next('invoices', 'number', $prefix, $pad);

        $invoice = DB::transaction(function () use ($proposal, $issued, $due, $invoiceNumber, $request): Invoice {
            $subtotalCents = (int) $proposal->lines->sum('line_total_cents');
            $taxCents = (int) $proposal->tax_cents;

            $invoice = Invoice::create([
                'client_id' => $proposal->client_id,
                'project_id' => $proposal->project_id,
                'proposal_id' => $proposal->id,
                'number' => $invoiceNumber,
                'status' => 'draft',
                'issued_date' => $issued,
                'due_date' => $due,
                'currency_code' => 'USD',
                'subtotal_cents' => $subtotalCents,
                'tax_cents' => $taxCents,
                'total_cents' => $subtotalCents + $taxCents,
                'notes' => $proposal->notes,
            ]);

            $position = 1;
            foreach ($proposal->lines as $line) {
                InvoiceLine::create([
                    'invoice_id' => $invoice->id,
                    'position' => $position++,
                    'description' => $line->description,
                    'quantity' => (int) $line->quantity,
                    'unit_price_cents' => (int) $line->unit_price_cents,
                    'line_total_cents' => (int) $line->line_total_cents,
                ]);
            }

            return $invoice;
        });

        ActivityLog::add('proposal.converted_to_invoice', $proposal, ['invoice_id' => $invoice->id]);

        return redirect()
            ->route('admin.invoices.show', $invoice)
            ->with('success', 'Invoice created from proposal.');
    }

    private function notifyClientProposalSent(Proposal $proposal): void
    {
        $proposal->loadMissing('client');

        $users = User::query()
            ->where('role', 'client')
            ->where('client_id', $proposal->client_id)
            ->get()
            ->filter(fn (User $u): bool => $u->portalCan('proposals'));

        if ($users->isNotEmpty()) {
            Notification::send($users, new ProposalSentNotification($proposal));
            return;
        }

        $email = $proposal->client?->contact_email;
        if ($email) {
            Notification::route('mail', $email)->notify(new ProposalSentNotification($proposal));
        }
    }
}
