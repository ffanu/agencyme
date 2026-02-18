<?php

use App\Http\Controllers\Admin\ActivityController as AdminActivityController;
use App\Http\Controllers\Admin\ClientController;
use App\Http\Controllers\Admin\ClientUserController as AdminClientUserController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\DeliverableController as AdminDeliverableController;
use App\Http\Controllers\Admin\DeliverableFileController as AdminDeliverableFileController;
use App\Http\Controllers\Admin\ExpenseController as AdminExpenseController;
use App\Http\Controllers\Admin\InvoicePaymentController;
use App\Http\Controllers\Admin\InvoiceController;
use App\Http\Controllers\Admin\InvoicePdfController as AdminInvoicePdfController;
use App\Http\Controllers\Admin\ProposalController as AdminProposalController;
use App\Http\Controllers\Admin\ProposalPdfController as AdminProposalPdfController;
use App\Http\Controllers\Admin\ProjectController;
use App\Http\Controllers\Admin\ProjectTaskController;
use App\Http\Controllers\Admin\RecurringInvoiceController as AdminRecurringInvoiceController;
use App\Http\Controllers\Admin\ReportController as AdminReportController;
use App\Http\Controllers\Admin\SettingsController as AdminSettingsController;
use App\Http\Controllers\Admin\TaskBoardController as AdminTaskBoardController;
use App\Http\Controllers\Admin\TicketController as AdminTicketController;
use App\Http\Controllers\Admin\TicketMessageController as AdminTicketMessageController;
use App\Http\Controllers\Admin\TimeEntryController as AdminTimeEntryController;
use App\Http\Controllers\Admin\CommentController as AdminCommentController;
use App\Http\Controllers\DemoLoginController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Portal\DashboardController as PortalDashboardController;
use App\Http\Controllers\Portal\DeliverableController as PortalDeliverableController;
use App\Http\Controllers\Portal\InvoiceController as PortalInvoiceController;
use App\Http\Controllers\Portal\InvoicePdfController as PortalInvoicePdfController;
use App\Http\Controllers\Portal\ProposalController as PortalProposalController;
use App\Http\Controllers\Portal\ProposalPdfController as PortalProposalPdfController;
use App\Http\Controllers\Portal\ProjectController as PortalProjectController;
use App\Http\Controllers\Portal\TicketController as PortalTicketController;
use App\Http\Controllers\Portal\TicketMessageController as PortalTicketMessageController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (request()->user()) {
        return redirect()->route('dashboard');
    }

    return view('welcome');
});

Route::get('/demo-login/{type}', DemoLoginController::class)
    ->whereIn('type', ['admin', 'staff', 'client', 'limited'])
    ->name('demo.login');

Route::get('/dashboard', function () {
    $user = request()->user();

    if ($user === null) {
        return redirect()->route('login');
    }

    return $user->isClient()
        ? redirect()->route('portal.dashboard')
        : redirect()->route('admin.dashboard');
})->middleware(['auth'])->name('dashboard');

Route::middleware(['auth', 'role:admin,staff'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');

    Route::resource('clients', ClientController::class);
    Route::get('clients/{client}/users/create', [AdminClientUserController::class, 'create'])->name('clients.users.create');
    Route::post('clients/{client}/users', [AdminClientUserController::class, 'store'])->name('clients.users.store');
    Route::get('clients/{client}/users/{user}/edit', [AdminClientUserController::class, 'edit'])->name('clients.users.edit');
    Route::put('clients/{client}/users/{user}', [AdminClientUserController::class, 'update'])->name('clients.users.update');
    Route::delete('clients/{client}/users/{user}', [AdminClientUserController::class, 'destroy'])->name('clients.users.destroy');

    Route::resource('projects', ProjectController::class);
    Route::post('projects/{project}/tasks', [ProjectTaskController::class, 'store'])->name('projects.tasks.store');
    Route::patch('projects/{project}/tasks/{task}', [ProjectTaskController::class, 'update'])->name('projects.tasks.update');
    Route::delete('projects/{project}/tasks/{task}', [ProjectTaskController::class, 'destroy'])->name('projects.tasks.destroy');

    Route::get('tasks/board', [AdminTaskBoardController::class, 'index'])->name('tasks.board');
    Route::patch('tasks/{task}/status', [AdminTaskBoardController::class, 'updateStatus'])->name('tasks.status');

    Route::resource('invoices', InvoiceController::class);
    Route::get('invoices/{invoice}/pdf', [AdminInvoicePdfController::class, 'download'])->name('invoices.pdf');
    Route::post('invoices/{invoice}/mark-sent', [InvoiceController::class, 'markSent'])->name('invoices.markSent');
    Route::post('invoices/{invoice}/mark-paid', [InvoiceController::class, 'markPaid'])->name('invoices.markPaid');
    Route::post('invoices/{invoice}/payments', [InvoicePaymentController::class, 'store'])->name('invoices.payments.store');
    Route::delete('invoices/{invoice}/payments/{payment}', [InvoicePaymentController::class, 'destroy'])->name('invoices.payments.destroy');

    Route::resource('proposals', AdminProposalController::class);
    Route::get('proposals/{proposal}/pdf', [AdminProposalPdfController::class, 'download'])->name('proposals.pdf');
    Route::post('proposals/{proposal}/mark-sent', [AdminProposalController::class, 'markSent'])->name('proposals.markSent');
    Route::post('proposals/{proposal}/convert-to-invoice', [AdminProposalController::class, 'convertToInvoice'])->name('proposals.convertToInvoice');

    Route::resource('recurring-invoices', AdminRecurringInvoiceController::class);
    Route::post('recurring-invoices/{recurring_invoice}/run-now', [AdminRecurringInvoiceController::class, 'runNow'])->name('recurring-invoices.runNow');

    Route::resource('time-entries', AdminTimeEntryController::class);
    Route::resource('expenses', AdminExpenseController::class);
    Route::get('expenses/{expense}/receipt', [AdminExpenseController::class, 'downloadReceipt'])->name('expenses.receipt');

    Route::resource('deliverables', AdminDeliverableController::class);
    Route::post('deliverables/{deliverable}/files', [AdminDeliverableFileController::class, 'store'])->name('deliverables.files.store');
    Route::get('deliverables/{deliverable}/files/{deliverableFile}/preview', [AdminDeliverableFileController::class, 'preview'])->name('deliverables.files.preview');
    Route::get('deliverables/{deliverable}/files/{deliverableFile}/download', [AdminDeliverableFileController::class, 'download'])->name('deliverables.files.download');
    Route::delete('deliverables/{deliverable}/files/{deliverableFile}', [AdminDeliverableFileController::class, 'destroy'])->name('deliverables.files.destroy');

    Route::resource('tickets', AdminTicketController::class);
    Route::post('tickets/{ticket}/messages', [AdminTicketMessageController::class, 'store'])->name('tickets.messages.store');
    Route::get('tickets/{ticket}/messages/{ticketMessage}/download', [AdminTicketMessageController::class, 'download'])->name('tickets.messages.download');

    Route::get('reports', [AdminReportController::class, 'index'])->name('reports.index');
    Route::get('settings', [AdminSettingsController::class, 'edit'])->name('settings.edit');
    Route::put('settings', [AdminSettingsController::class, 'update'])->name('settings.update');
    Route::get('activity', [AdminActivityController::class, 'index'])->name('activity.index');

    Route::post('comments', [AdminCommentController::class, 'store'])->name('comments.store');
    Route::delete('comments/{comment}', [AdminCommentController::class, 'destroy'])->name('comments.destroy');
});

Route::middleware(['auth', 'role:client'])->prefix('portal')->name('portal.')->group(function () {
    Route::get('/', [PortalDashboardController::class, 'index'])->name('dashboard');

    Route::middleware('portalPerm:projects')->group(function () {
        Route::get('/projects', [PortalProjectController::class, 'index'])->name('projects.index');
        Route::get('/projects/{project}', [PortalProjectController::class, 'show'])->name('projects.show');
    });

    Route::middleware('portalPerm:invoices')->group(function () {
        Route::get('/invoices', [PortalInvoiceController::class, 'index'])->name('invoices.index');
        Route::get('/invoices/{invoice}', [PortalInvoiceController::class, 'show'])->name('invoices.show');
        Route::get('/invoices/{invoice}/pdf', [PortalInvoicePdfController::class, 'download'])->name('invoices.pdf');
    });

    Route::middleware('portalPerm:proposals')->group(function () {
        Route::get('/proposals', [PortalProposalController::class, 'index'])->name('proposals.index');
        Route::get('/proposals/{proposal}', [PortalProposalController::class, 'show'])->name('proposals.show');
        Route::get('/proposals/{proposal}/pdf', [PortalProposalPdfController::class, 'download'])->name('proposals.pdf');
        Route::post('/proposals/{proposal}/accept', [PortalProposalController::class, 'accept'])->name('proposals.accept');
        Route::post('/proposals/{proposal}/decline', [PortalProposalController::class, 'decline'])->name('proposals.decline');
    });

    Route::middleware('portalPerm:tickets')->group(function () {
        Route::get('/tickets', [PortalTicketController::class, 'index'])->name('tickets.index');
        Route::get('/tickets/create', [PortalTicketController::class, 'create'])->name('tickets.create');
        Route::post('/tickets', [PortalTicketController::class, 'store'])->name('tickets.store');
        Route::get('/tickets/{ticket}', [PortalTicketController::class, 'show'])->name('tickets.show');
        Route::post('/tickets/{ticket}/messages', [PortalTicketMessageController::class, 'store'])->name('tickets.messages.store');
        Route::get('/tickets/{ticket}/messages/{ticketMessage}/download', [PortalTicketMessageController::class, 'download'])->name('tickets.messages.download');
    });

    Route::middleware('portalPerm:deliverables')->group(function () {
        Route::get('/deliverables/{deliverable}', [PortalDeliverableController::class, 'show'])->name('deliverables.show');
        Route::post('/deliverables/{deliverable}/approve', [PortalDeliverableController::class, 'approve'])->name('deliverables.approve');
        Route::post('/deliverables/{deliverable}/reject', [PortalDeliverableController::class, 'reject'])->name('deliverables.reject');
        Route::get('/deliverables/{deliverable}/files/{deliverableFile}/preview', [PortalDeliverableController::class, 'previewFile'])->name('deliverables.files.preview');
        Route::get('/deliverables/{deliverable}/files/{deliverableFile}/download', [PortalDeliverableController::class, 'downloadFile'])->name('deliverables.files.download');
    });
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
