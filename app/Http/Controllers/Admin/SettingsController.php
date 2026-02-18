<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\ActivityLog;
use App\Support\Settings;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class SettingsController extends Controller
{
    public function edit(): View
    {
        return view('admin.settings.edit', [
            'settings' => [
                'company_name' => (string) Settings::get('company.name', 'Demo Agency'),
                'company_address' => (string) Settings::get('company.address', "100 Market Street\nSan Francisco, CA\nUnited States"),
                'invoice_prefix' => (string) Settings::get('invoices.prefix', 'INV-'),
                'invoice_padding' => (int) Settings::getInt('invoices.padding', 5),
                'invoice_due_days' => (int) Settings::getInt('invoices.due_days', 14),
                'proposal_prefix' => (string) Settings::get('proposals.prefix', 'PRO-'),
                'proposal_padding' => (int) Settings::getInt('proposals.padding', 5),
                'default_hourly_rate' => (string) Settings::get('time.default_hourly_rate', '100'),
            ],
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'company_name' => ['required', 'string', 'max:255'],
            'company_address' => ['nullable', 'string', 'max:2000'],
            'invoice_prefix' => ['required', 'string', 'max:20'],
            'invoice_padding' => ['required', 'integer', 'min:1', 'max:10'],
            'invoice_due_days' => ['required', 'integer', 'min:0', 'max:365'],
            'proposal_prefix' => ['required', 'string', 'max:20'],
            'proposal_padding' => ['required', 'integer', 'min:1', 'max:10'],
            'default_hourly_rate' => ['required', 'numeric', 'min:0'],
        ]);

        Settings::setMany([
            'company.name' => $data['company_name'],
            'company.address' => $data['company_address'] ?? '',
            'invoices.prefix' => $data['invoice_prefix'],
            'invoices.padding' => (string) $data['invoice_padding'],
            'invoices.due_days' => (string) $data['invoice_due_days'],
            'proposals.prefix' => $data['proposal_prefix'],
            'proposals.padding' => (string) $data['proposal_padding'],
            'time.default_hourly_rate' => (string) $data['default_hourly_rate'],
        ], 'system');

        ActivityLog::add('settings.updated');

        return redirect()
            ->route('admin.settings.edit')
            ->with('success', 'Settings saved.');
    }
}
