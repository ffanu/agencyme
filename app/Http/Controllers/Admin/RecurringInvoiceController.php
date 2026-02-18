<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Client;
use App\Models\Invoice;
use App\Models\InvoiceLine;
use App\Models\Project;
use App\Models\RecurringInvoice;
use App\Models\RecurringInvoiceLine;
use App\Support\ActivityLog;
use App\Support\Numbering;
use App\Support\Settings;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class RecurringInvoiceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        return view('admin.recurring-invoices.index', [
            'recurringInvoices' => RecurringInvoice::with(['client', 'project'])->latest()->paginate(15),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('admin.recurring-invoices.create', [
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
            'title' => ['required', 'string', 'max:255'],
            'status' => ['required', 'in:active,paused'],
            'interval_unit' => ['required', 'in:week,month'],
            'interval_count' => ['required', 'integer', 'min:1', 'max:12'],
            'next_run_date' => ['required', 'date'],
            'due_days' => ['required', 'integer', 'min:0', 'max:365'],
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

        $taxCents = (int) round(((float) ($data['tax'] ?? 0)) * 100);
        $lines = $data['lines'];
        unset($data['lines'], $data['tax']);

        $data['currency_code'] = 'USD';
        $data['tax_cents'] = $taxCents;

        $recurringInvoice = DB::transaction(function () use ($data, $lines): RecurringInvoice {
            $recurringInvoice = RecurringInvoice::create($data);

            $position = 1;
            foreach ($lines as $line) {
                $unitCents = (int) round(((float) $line['unit_price']) * 100);
                $qty = (int) $line['quantity'];

                RecurringInvoiceLine::create([
                    'recurring_invoice_id' => $recurringInvoice->id,
                    'position' => $position++,
                    'description' => $line['description'],
                    'quantity' => $qty,
                    'unit_price_cents' => $unitCents,
                    'line_total_cents' => $qty * $unitCents,
                ]);
            }

            return $recurringInvoice;
        });

        ActivityLog::add('recurring_invoice.created', $recurringInvoice);

        return redirect()
            ->route('admin.recurring-invoices.show', $recurringInvoice)
            ->with('success', 'Recurring invoice created.');
    }

    /**
     * Display the specified resource.
     */
    public function show(RecurringInvoice $recurring_invoice): View
    {
        $recurring_invoice->load(['client', 'project', 'lines']);

        return view('admin.recurring-invoices.show', [
            'recurringInvoice' => $recurring_invoice,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(RecurringInvoice $recurring_invoice): View
    {
        $recurring_invoice->load(['lines']);

        return view('admin.recurring-invoices.edit', [
            'recurringInvoice' => $recurring_invoice,
            'clients' => Client::orderBy('name')->get(),
            'projects' => Project::with('client')->orderBy('name')->get(),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, RecurringInvoice $recurring_invoice): RedirectResponse
    {
        $data = $request->validate([
            'client_id' => ['required', 'exists:clients,id'],
            'project_id' => ['nullable', 'exists:projects,id'],
            'title' => ['required', 'string', 'max:255'],
            'status' => ['required', 'in:active,paused'],
            'interval_unit' => ['required', 'in:week,month'],
            'interval_count' => ['required', 'integer', 'min:1', 'max:12'],
            'next_run_date' => ['required', 'date'],
            'due_days' => ['required', 'integer', 'min:0', 'max:365'],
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

        $taxCents = (int) round(((float) ($data['tax'] ?? 0)) * 100);
        $lines = $data['lines'];
        unset($data['lines'], $data['tax']);

        $data['currency_code'] = 'USD';
        $data['tax_cents'] = $taxCents;

        DB::transaction(function () use ($recurring_invoice, $data, $lines): void {
            $recurring_invoice->update($data);
            $recurring_invoice->lines()->delete();

            $position = 1;
            foreach ($lines as $line) {
                $unitCents = (int) round(((float) $line['unit_price']) * 100);
                $qty = (int) $line['quantity'];

                $recurring_invoice->lines()->create([
                    'position' => $position++,
                    'description' => $line['description'],
                    'quantity' => $qty,
                    'unit_price_cents' => $unitCents,
                    'line_total_cents' => $qty * $unitCents,
                ]);
            }
        });

        ActivityLog::add('recurring_invoice.updated', $recurring_invoice);

        return redirect()
            ->route('admin.recurring-invoices.show', $recurring_invoice)
            ->with('success', 'Recurring invoice updated.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(RecurringInvoice $recurring_invoice): RedirectResponse
    {
        $recurring_invoice->delete();

        ActivityLog::add('recurring_invoice.deleted');

        return redirect()
            ->route('admin.recurring-invoices.index')
            ->with('success', 'Recurring invoice deleted.');
    }

    public function runNow(RecurringInvoice $recurring_invoice): RedirectResponse
    {
        if ($recurring_invoice->status !== 'active') {
            return redirect()
                ->route('admin.recurring-invoices.show', $recurring_invoice)
                ->with('success', 'Recurring invoice is paused.');
        }

        $recurring_invoice->load(['lines']);

        $issuedDate = now()->toDateString();
        $dueDate = now()->addDays((int) $recurring_invoice->due_days)->toDateString();

        $prefix = (string) Settings::get('invoices.prefix', 'INV-');
        $pad = Settings::getInt('invoices.padding', 5);
        $invoiceNumber = Numbering::next('invoices', 'number', $prefix, $pad);

        $invoice = DB::transaction(function () use ($recurring_invoice, $issuedDate, $dueDate, $invoiceNumber): Invoice {
            $subtotalCents = (int) $recurring_invoice->lines->sum('line_total_cents');
            $taxCents = (int) $recurring_invoice->tax_cents;

            $invoice = Invoice::create([
                'client_id' => $recurring_invoice->client_id,
                'project_id' => $recurring_invoice->project_id,
                'number' => $invoiceNumber,
                'status' => 'draft',
                'issued_date' => $issuedDate,
                'due_date' => $dueDate,
                'currency_code' => 'USD',
                'subtotal_cents' => $subtotalCents,
                'tax_cents' => $taxCents,
                'total_cents' => $subtotalCents + $taxCents,
                'notes' => $recurring_invoice->notes,
            ]);

            $position = 1;
            foreach ($recurring_invoice->lines as $line) {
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

        $recurring_invoice->update([
            'last_run_date' => now()->toDateString(),
            'next_run_date' => $this->calculateNextRunDate($recurring_invoice),
        ]);

        ActivityLog::add('recurring_invoice.ran', $recurring_invoice, ['invoice_id' => $invoice->id]);

        return redirect()
            ->route('admin.invoices.show', $invoice)
            ->with('success', 'Invoice created from recurring template.');
    }

    private function calculateNextRunDate(RecurringInvoice $recurringInvoice): string
    {
        $base = Carbon::parse($recurringInvoice->next_run_date);
        $count = (int) $recurringInvoice->interval_count;

        $next = $recurringInvoice->interval_unit === 'week'
            ? $base->addWeeks($count)
            : $base->addMonthsNoOverflow($count);

        return $next->toDateString();
    }
}
