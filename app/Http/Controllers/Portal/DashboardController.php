<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use App\Models\Project;
use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $user = request()->user();

        $canProjects = $user->portalCan('projects');
        $canInvoices = $user->portalCan('invoices');

        return view('portal.dashboard', [
            'canProjects' => $canProjects,
            'canInvoices' => $canInvoices,
            'projects' => $canProjects
                ? Project::where('client_id', $user->client_id)->latest()->take(5)->get()
                : collect(),
            'invoices' => $canInvoices
                ? Invoice::where('client_id', $user->client_id)->latest()->take(5)->get()
                : collect(),
            'projectCount' => $canProjects
                ? Project::where('client_id', $user->client_id)->count()
                : 0,
            'invoiceCount' => $canInvoices
                ? Invoice::where('client_id', $user->client_id)->count()
                : 0,
        ]);
    }
}
