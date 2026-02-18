<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Client;
use App\Models\Invoice;
use App\Models\Project;
use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        return view('admin.dashboard', [
            'clientCount' => Client::count(),
            'activeProjectCount' => Project::where('status', 'active')->count(),
            'openInvoiceCount' => Invoice::whereIn('status', ['draft', 'sent'])->count(),
            'recentProjects' => Project::with('client')->latest()->take(5)->get(),
            'recentInvoices' => Invoice::with('client')->latest()->take(5)->get(),
        ]);
    }
}
