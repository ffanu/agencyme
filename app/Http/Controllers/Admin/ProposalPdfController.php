<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Proposal;
use App\Support\Pdf\SimplePdf;
use App\Support\Settings;

class ProposalPdfController extends Controller
{
    public function download(Proposal $proposal)
    {
        $pdf = SimplePdf::proposal(
            $proposal,
            (string) Settings::get('company.name', config('app.name')),
            (string) Settings::get('company.address', ''),
        );

        $filename = $proposal->number.'.pdf';

        return response($pdf, 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="'.$filename.'"',
        ]);
    }
}

