<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Expense;
use App\Models\Project;
use App\Support\ActivityLog;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ExpenseController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        return view('admin.expenses.index', [
            'expenses' => Expense::with(['project.client', 'createdBy'])->latest('expense_date')->paginate(20),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('admin.expenses.create', [
            'projects' => Project::with('client')->orderBy('name')->get(),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'project_id' => ['required', 'exists:projects,id'],
            'expense_date' => ['required', 'date'],
            'description' => ['required', 'string', 'max:255'],
            'amount' => ['required', 'numeric', 'min:0'],
            'billable' => ['nullable', 'boolean'],
            'receipt' => ['nullable', 'file', 'max:5120', 'mimes:pdf,jpg,jpeg,png'],
        ]);

        $receiptPath = null;
        $receiptName = null;
        if ($request->hasFile('receipt')) {
            $file = $request->file('receipt');
            $receiptName = $file->getClientOriginalName();
            $receiptPath = $file->storeAs(
                'private/expenses',
                (string) Str::uuid().'_'.preg_replace('/[^A-Za-z0-9._-]/', '_', $receiptName),
            );
        }

        $expense = Expense::create([
            'project_id' => $data['project_id'],
            'created_by_user_id' => $request->user()->id,
            'expense_date' => $data['expense_date'],
            'description' => $data['description'],
            'amount_cents' => (int) round(((float) $data['amount']) * 100),
            'currency_code' => 'USD',
            'billable' => (bool) ($data['billable'] ?? false),
            'receipt_path' => $receiptPath,
            'receipt_name' => $receiptName,
        ]);

        ActivityLog::add('expense.created', $expense);

        return redirect()
            ->route('admin.expenses.show', $expense)
            ->with('success', 'Expense created.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Expense $expense): View
    {
        $expense->load(['project.client', 'createdBy']);

        return view('admin.expenses.show', [
            'expense' => $expense,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Expense $expense): View
    {
        return view('admin.expenses.edit', [
            'expense' => $expense,
            'projects' => Project::with('client')->orderBy('name')->get(),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Expense $expense): RedirectResponse
    {
        $data = $request->validate([
            'project_id' => ['required', 'exists:projects,id'],
            'expense_date' => ['required', 'date'],
            'description' => ['required', 'string', 'max:255'],
            'amount' => ['required', 'numeric', 'min:0'],
            'billable' => ['nullable', 'boolean'],
            'receipt' => ['nullable', 'file', 'max:5120', 'mimes:pdf,jpg,jpeg,png'],
        ]);

        $receiptPath = $expense->receipt_path;
        $receiptName = $expense->receipt_name;

        if ($request->hasFile('receipt')) {
            if ($receiptPath) {
                Storage::delete($receiptPath);
            }

            $file = $request->file('receipt');
            $receiptName = $file->getClientOriginalName();
            $receiptPath = $file->storeAs(
                'private/expenses',
                (string) Str::uuid().'_'.preg_replace('/[^A-Za-z0-9._-]/', '_', $receiptName),
            );
        }

        $expense->update([
            'project_id' => $data['project_id'],
            'expense_date' => $data['expense_date'],
            'description' => $data['description'],
            'amount_cents' => (int) round(((float) $data['amount']) * 100),
            'currency_code' => 'USD',
            'billable' => (bool) ($data['billable'] ?? false),
            'receipt_path' => $receiptPath,
            'receipt_name' => $receiptName,
        ]);

        ActivityLog::add('expense.updated', $expense);

        return redirect()
            ->route('admin.expenses.show', $expense)
            ->with('success', 'Expense updated.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Expense $expense): RedirectResponse
    {
        if ($expense->receipt_path) {
            Storage::delete($expense->receipt_path);
        }

        $expense->delete();

        ActivityLog::add('expense.deleted');

        return redirect()
            ->route('admin.expenses.index')
            ->with('success', 'Expense deleted.');
    }

    public function downloadReceipt(Expense $expense)
    {
        if (! $expense->receipt_path) {
            abort(404);
        }

        return Storage::download($expense->receipt_path, $expense->receipt_name ?: 'receipt');
    }
}
