<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Models\Proposal;
use App\Support\Pdf\SimplePdf;
use App\Support\Settings;
use Illuminate\Http\Request;

class ProposalPdfController extends Controller
{
    public function download(Request $request, string $proposal)
    {
        $user = $request->user();

        $proposalModel = Proposal::query()
            ->where('client_id', $user->client_id)
            ->findOrFail($proposal);

        $pdf = SimplePdf::proposal(
            $proposalModel,
            (string) Settings::get('company.name', config('app.name')),
            (string) Settings::get('company.address', ''),
        );

        $filename = $proposalModel->number.'.pdf';

        return response($pdf, 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="'.$filename.'"',
        ]);
    }
}

