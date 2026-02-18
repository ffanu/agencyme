<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Client;
use App\Models\Invoice;
use App\Models\InvoiceLine;
use App\Models\Project;
use App\Models\User;
use App\Notifications\InvoiceSentNotification;
use App\Support\Numbering;
use App\Support\Settings;
use Illuminate\Contracts\View\View;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;

class InvoiceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        return view('admin.invoices.index', [
            'invoices' => Invoice::with(['client', 'project'])->latest()->paginate(15),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('admin.invoices.create', [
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
            'number' => ['nullable', 'string', 'max:50', 'unique:invoices,number'],
            'status' => ['required', 'in:draft,sent,paid'],
            'issued_date' => ['nullable', 'date'],
            'due_date' => ['nullable', 'date'],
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
        $dueDays = Settings::getInt('invoices.due_days', 14);
        $due = $data['due_date'] ?? now()->addDays($dueDays)->toDateString();
        $taxCents = (int) round(((float) ($data['tax'] ?? 0)) * 100);

        $lines = $data['lines'];
        unset($data['lines'], $data['tax']);

        $data['issued_date'] = $issued;
        $data['due_date'] = $due;
        $data['currency_code'] = 'USD';
        $prefix = (string) Settings::get('invoices.prefix', 'INV-');
        $pad = Settings::getInt('invoices.padding', 5);
        $data['number'] = $data['number'] ?: Numbering::next('invoices', 'number', $prefix, $pad);

        $now = now();
        $data['sent_at'] = $data['status'] === 'sent' || $data['status'] === 'paid' ? $now : null;
        $data['paid_at'] = $data['status'] === 'paid' ? $now : null;

        try {
            $invoice = DB::transaction(function () use ($data, $lines, $taxCents): Invoice {
                $subtotalCents = 0;

                foreach ($lines as $line) {
                    $subtotalCents += (int) $line['quantity'] * (int) round(((float) $line['unit_price']) * 100);
                }

                $invoice = Invoice::create([
                    ...$data,
                    'subtotal_cents' => $subtotalCents,
                    'tax_cents' => $taxCents,
                    'total_cents' => $subtotalCents + $taxCents,
                ]);

                $position = 1;
                foreach ($lines as $line) {
                    $unitCents = (int) round(((float) $line['unit_price']) * 100);
                    $qty = (int) $line['quantity'];

                    InvoiceLine::create([
                        'invoice_id' => $invoice->id,
                        'position' => $position++,
                        'description' => $line['description'],
                        'quantity' => $qty,
                        'unit_price_cents' => $unitCents,
                        'line_total_cents' => $qty * $unitCents,
                    ]);
                }

                return $invoice;
            });
        } catch (QueryException $e) {
            // Fallback in case invoice number collides.
            $message = (string) $e->getMessage();
            $isNumberUniqueViolation = str_contains($message, 'invoices_number_unique')
                || str_contains($message, 'UNIQUE constraint failed: invoices.number')
                || str_contains($message, 'invoices.number');

            if (! $isNumberUniqueViolation) {
                throw $e;
            }

            return back()
                ->withErrors(['number' => 'Invoice number already exists. Please try again.'])
                ->withInput();
        }

        if ($invoice->status === 'sent') {
            $this->notifyClientInvoiceSent($invoice);
        }

        return redirect()
            ->route('admin.invoices.show', $invoice)
            ->with('success', 'Invoice created.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Invoice $invoice): View
    {
        $invoice->load(['client', 'project', 'lines', 'payments.createdBy', 'comments.user']);

        return view('admin.invoices.show', [
            'invoice' => $invoice,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Invoice $invoice): View
    {
        $invoice->load(['lines']);

        return view('admin.invoices.edit', [
            'invoice' => $invoice,
            'clients' => Client::orderBy('name')->get(),
            'projects' => Project::with('client')->orderBy('name')->get(),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Invoice $invoice): RedirectResponse
    {
        $wasSent = $invoice->sent_at !== null;

        $data = $request->validate([
            'client_id' => ['required', 'exists:clients,id'],
            'project_id' => ['nullable', 'exists:projects,id'],
            'number' => ['required', 'string', 'max:50', 'unique:invoices,number,'.$invoice->id],
            'status' => ['required', 'in:draft,sent,paid'],
            'issued_date' => ['nullable', 'date'],
            'due_date' => ['nullable', 'date'],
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
        $dueDays = Settings::getInt('invoices.due_days', 14);
        $due = $data['due_date'] ?? now()->addDays($dueDays)->toDateString();
        $taxCents = (int) round(((float) ($data['tax'] ?? 0)) * 100);

        $lines = $data['lines'];
        unset($data['lines'], $data['tax']);

        $data['issued_date'] = $issued;
        $data['due_date'] = $due;
        $data['currency_code'] = 'USD';

        $now = now();
        $data['sent_at'] = $data['status'] === 'sent' || $data['status'] === 'paid'
            ? ($invoice->sent_at ?? $now)
            : null;
        $data['paid_at'] = $data['status'] === 'paid' ? ($invoice->paid_at ?? $now) : null;

        DB::transaction(function () use ($invoice, $data, $lines, $taxCents): void {
            $subtotalCents = 0;

            foreach ($lines as $line) {
                $subtotalCents += (int) $line['quantity'] * (int) round(((float) $line['unit_price']) * 100);
            }

            $invoice->update([
                ...$data,
                'subtotal_cents' => $subtotalCents,
                'tax_cents' => $taxCents,
                'total_cents' => $subtotalCents + $taxCents,
            ]);

            $invoice->lines()->delete();

            $position = 1;
            foreach ($lines as $line) {
                $unitCents = (int) round(((float) $line['unit_price']) * 100);
                $qty = (int) $line['quantity'];

                $invoice->lines()->create([
                    'position' => $position++,
                    'description' => $line['description'],
                    'quantity' => $qty,
                    'unit_price_cents' => $unitCents,
                    'line_total_cents' => $qty * $unitCents,
                ]);
            }
        });

        if (! $wasSent && $invoice->sent_at !== null && $invoice->status === 'sent') {
            $this->notifyClientInvoiceSent($invoice);
        }

        return redirect()
            ->route('admin.invoices.show', $invoice)
            ->with('success', 'Invoice updated.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Invoice $invoice): RedirectResponse
    {
        $invoice->delete();

        return redirect()
            ->route('admin.invoices.index')
            ->with('success', 'Invoice deleted.');
    }

    public function markSent(Invoice $invoice): RedirectResponse
    {
        if ($invoice->status === 'paid') {
            return redirect()
                ->route('admin.invoices.show', $invoice)
                ->with('success', 'Invoice is already paid.');
        }

        $wasSent = $invoice->sent_at !== null;

        $invoice->update([
            'status' => 'sent',
            'sent_at' => $invoice->sent_at ?? now(),
        ]);

        if (! $wasSent) {
            $this->notifyClientInvoiceSent($invoice);
        }

        return redirect()
            ->route('admin.invoices.show', $invoice)
            ->with('success', 'Invoice marked as sent.');
    }

    public function markPaid(Invoice $invoice): RedirectResponse
    {
        $invoice->update([
            'status' => 'paid',
            'sent_at' => $invoice->sent_at ?? now(),
            'paid_at' => $invoice->paid_at ?? now(),
        ]);

        return redirect()
            ->route('admin.invoices.show', $invoice)
            ->with('success', 'Invoice marked as paid.');
    }

    // Invoice numbers are generated via Settings + Numbering.

    private function notifyClientInvoiceSent(Invoice $invoice): void
    {
        $invoice->loadMissing('client');

        $users = User::query()
            ->where('role', 'client')
            ->where('client_id', $invoice->client_id)
            ->get()
            ->filter(fn (User $u): bool => $u->portalCan('invoices'));

        if ($users->isNotEmpty()) {
            Notification::send($users, new InvoiceSentNotification($invoice));
            return;
        }

        $email = $invoice->client?->contact_email;
        if ($email) {
            Notification::route('mail', $email)->notify(new InvoiceSentNotification($invoice));
        }
    }
}
