<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use Illuminate\Contracts\View\View;

class InvoiceController extends Controller
{
    public function index(): View
    {
        $user = request()->user();

        return view('portal.invoices.index', [
            'invoices' => Invoice::with('project')
                ->where('client_id', $user->client_id)
                ->latest()
                ->paginate(15),
        ]);
    }

    public function show(string $invoice): View
    {
        $user = request()->user();

        $invoiceModel = Invoice::with(['project', 'lines'])
            ->where('client_id', $user->client_id)
            ->findOrFail($invoice);

        return view('portal.invoices.show', [
            'invoice' => $invoiceModel,
        ]);
    }
}
