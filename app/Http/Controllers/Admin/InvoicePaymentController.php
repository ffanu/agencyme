<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use App\Models\Payment;
use App\Support\ActivityLog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class InvoicePaymentController extends Controller
{
    public function store(Request $request, Invoice $invoice): RedirectResponse
    {
        $data = $request->validate([
            'amount' => ['required', 'numeric', 'min:0.01'],
            'paid_date' => ['required', 'date'],
            'method' => ['nullable', 'string', 'max:50'],
            'reference' => ['nullable', 'string', 'max:100'],
            'notes' => ['nullable', 'string'],
        ]);

        $amountCents = (int) round(((float) $data['amount']) * 100);

        $invoice->payments()->create([
            'created_by_user_id' => $request->user()->id,
            'amount_cents' => $amountCents,
            'currency_code' => 'USD',
            'method' => $data['method'] ?: 'manual',
            'reference' => $data['reference'] ?? null,
            'paid_date' => $data['paid_date'],
            'notes' => $data['notes'] ?? null,
        ]);

        $paidCents = (int) $invoice->payments()->sum('amount_cents');

        if ($paidCents >= (int) $invoice->total_cents) {
            $invoice->update([
                'status' => 'paid',
                'sent_at' => $invoice->sent_at ?? now(),
                'paid_at' => $invoice->paid_at ?? now(),
            ]);
        }

        ActivityLog::add('payment.created', $invoice, ['amount_cents' => $amountCents]);

        return redirect()
            ->route('admin.invoices.show', $invoice)
            ->with('success', 'Payment recorded.');
    }

    public function destroy(Request $request, Invoice $invoice, Payment $payment): RedirectResponse
    {
        if ((int) $payment->invoice_id !== (int) $invoice->id) {
            abort(404);
        }

        $payment->delete();

        $paidCents = (int) $invoice->payments()->sum('amount_cents');

        if ($invoice->status === 'paid' && $paidCents < (int) $invoice->total_cents) {
            $invoice->update([
                'status' => $invoice->sent_at ? 'sent' : 'draft',
                'paid_at' => null,
            ]);
        }

        ActivityLog::add('payment.deleted', $invoice);

        return redirect()
            ->route('admin.invoices.show', $invoice)
            ->with('success', 'Payment deleted.');
    }
}
