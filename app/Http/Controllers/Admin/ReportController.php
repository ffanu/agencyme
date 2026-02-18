<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Expense;
use App\Models\Invoice;
use App\Models\TimeEntry;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Carbon;

class ReportController extends Controller
{
    public function index(): View
    {
        $today = Carbon::today();

        $paidRevenueCents = (int) Invoice::where('status', 'paid')->sum('total_cents');

        $openInvoices = Invoice::query()
            ->withSum('payments', 'amount_cents')
            ->whereIn('status', ['draft', 'sent'])
            ->get();

        $outstandingCents = (int) $openInvoices->sum(function (Invoice $invoice): int {
            $paid = (int) ($invoice->payments_sum_amount_cents ?? 0);
            $due = (int) $invoice->total_cents;

            return max($due - $paid, 0);
        });

        $aging = [
            '0_30' => 0,
            '31_60' => 0,
            '61_90' => 0,
            '90_plus' => 0,
        ];

        $sentInvoices = Invoice::query()
            ->withSum('payments', 'amount_cents')
            ->where('status', 'sent')
            ->whereNotNull('due_date')
            ->get();

        foreach ($sentInvoices as $invoice) {
            if (! $invoice->due_date) {
                continue;
            }

            $paid = (int) ($invoice->payments_sum_amount_cents ?? 0);
            $remaining = max(((int) $invoice->total_cents) - $paid, 0);
            if ($remaining === 0) {
                continue;
            }

            $days = $invoice->due_date->diffInDays($today, false);
            if ($days <= 0) {
                $aging['0_30'] += $remaining;
            } elseif ($days <= 30) {
                $aging['0_30'] += $remaining;
            } elseif ($days <= 60) {
                $aging['31_60'] += $remaining;
            } elseif ($days <= 90) {
                $aging['61_90'] += $remaining;
            } else {
                $aging['90_plus'] += $remaining;
            }
        }

        $since = $today->copy()->subDays(30)->toDateString();

        $timeEntries = TimeEntry::query()->whereDate('work_date', '>=', $since)->get();
        $billableMinutes = (int) $timeEntries->where('billable', true)->sum('duration_minutes');
        $totalMinutes = (int) $timeEntries->sum('duration_minutes');

        $billableValueCents = (int) $timeEntries->where('billable', true)->sum(function (TimeEntry $t): int {
            // minutes * rate / 60
            return (int) round(((int) $t->duration_minutes) * ((int) $t->hourly_rate_cents) / 60);
        });

        $expenseCents = (int) Expense::query()->whereDate('expense_date', '>=', $since)->sum('amount_cents');

        return view('admin.reports.index', [
            'paidRevenueCents' => $paidRevenueCents,
            'outstandingCents' => $outstandingCents,
            'aging' => $aging,
            'since' => $since,
            'billableMinutes' => $billableMinutes,
            'totalMinutes' => $totalMinutes,
            'billableValueCents' => $billableValueCents,
            'expenseCents' => $expenseCents,
        ]);
    }
}
