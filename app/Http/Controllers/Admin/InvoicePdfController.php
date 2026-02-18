<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use App\Support\Pdf\SimplePdf;
use App\Support\Settings;

class InvoicePdfController extends Controller
{
    public function download(Invoice $invoice)
    {
        $pdf = SimplePdf::invoice(
            $invoice,
            (string) Settings::get('company.name', config('app.name')),
            (string) Settings::get('company.address', ''),
        );

        $filename = $invoice->number.'.pdf';

        return response($pdf, 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="'.$filename.'"',
        ]);
    }
}

