<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use App\Support\Pdf\SimplePdf;
use App\Support\Settings;
use Illuminate\Http\Request;

class InvoicePdfController extends Controller
{
    public function download(Request $request, string $invoice)
    {
        $user = $request->user();

        $invoiceModel = Invoice::query()
            ->where('client_id', $user->client_id)
            ->findOrFail($invoice);

        $pdf = SimplePdf::invoice(
            $invoiceModel,
            (string) Settings::get('company.name', config('app.name')),
            (string) Settings::get('company.address', ''),
        );

        $filename = $invoiceModel->number.'.pdf';

        return response($pdf, 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="'.$filename.'"',
        ]);
    }
}

