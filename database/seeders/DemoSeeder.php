<?php

namespace Database\Seeders;

use App\Models\Client;
use App\Models\Comment;
use App\Models\Deliverable;
use App\Models\DeliverableFile;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\Project;
use App\Models\Proposal;
use App\Models\ProposalLine;
use App\Models\RecurringInvoice;
use App\Models\RecurringInvoiceLine;
use App\Models\Task;
use App\Models\Ticket;
use App\Models\TicketMessage;
use App\Models\TimeEntry;
use App\Models\User;
use App\Support\Settings;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class DemoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::transaction(function (): void {
            Settings::setMany([
                'company.name' => 'Demo Agency',
                'company.address' => "100 Market Street\nSan Francisco, CA 94105\nUnited States",
                'invoices.prefix' => 'INV-',
                'invoices.padding' => '5',
                'invoices.due_days' => '14',
                'proposals.prefix' => 'PRO-',
                'proposals.padding' => '5',
                'time.default_hourly_rate' => '150',
            ], 'system');

            $acme = Client::firstOrCreate(
                ['name' => 'Acme Corporation'],
                [
                    'contact_name' => 'Taylor Client',
                    'contact_email' => 'client@demo.test',
                    'contact_phone' => '+1 (555) 010-1000',
                    'address' => "100 Market Street\nSan Francisco, CA 94105\nUnited States",
                    'notes' => 'Demo client for the portal.',
                    'status' => 'active',
                ]
            );

            $globex = Client::firstOrCreate(
                ['name' => 'Globex LLC'],
                [
                    'contact_name' => 'Morgan Buyer',
                    'contact_email' => 'morgan@globex.test',
                    'contact_phone' => '+1 (555) 010-2000',
                    'address' => "200 Elm Street\nAustin, TX 73301\nUnited States",
                    'notes' => 'Second demo client.',
                    'status' => 'active',
                ]
            );

            $admin = User::firstOrCreate(
                ['email' => 'admin@demo.test'],
                [
                    'name' => 'Admin Demo',
                    'password' => Hash::make('password'),
                    'role' => 'admin',
                    'email_verified_at' => now(),
                ]
            );

            $staff = User::firstOrCreate(
                ['email' => 'staff@demo.test'],
                [
                    'name' => 'Staff Demo',
                    'password' => Hash::make('password'),
                    'role' => 'staff',
                    'email_verified_at' => now(),
                ]
            );

            $clientUser = User::firstOrCreate(
                ['email' => 'client@demo.test'],
                [
                    'name' => 'Client Demo',
                    'password' => Hash::make('password'),
                    'role' => 'client',
                    'client_id' => $acme->id,
                    'email_verified_at' => now(),
                ]
            );

            User::firstOrCreate(
                ['email' => 'limited@demo.test'],
                [
                    'name' => 'Client Limited',
                    'password' => Hash::make('password'),
                    'role' => 'client',
                    'client_id' => $acme->id,
                    'portal_permissions' => [
                        'projects' => true,
                        'invoices' => true,
                        'proposals' => false,
                        'tickets' => false,
                        'deliverables' => false,
                    ],
                    'email_verified_at' => now(),
                ]
            );

            $project = Project::firstOrCreate(
                [
                    'client_id' => $acme->id,
                    'name' => 'Website Redesign',
                ],
                [
                    'description' => "Full redesign of marketing website.\nIncludes copy refresh, new UI, and implementation handoff.",
                    'status' => 'active',
                    'start_date' => now()->subDays(7)->toDateString(),
                    'due_date' => now()->addDays(21)->toDateString(),
                    'budget_cents' => 250000,
                ]
            );

            Project::firstOrCreate(
                [
                    'client_id' => $globex->id,
                    'name' => 'Brand Kit + Pitch Deck',
                ],
                [
                    'description' => "Brand refresh kit and 12-slide pitch deck.\nDelivered as Figma + PDF.",
                    'status' => 'on_hold',
                    'start_date' => now()->subDays(3)->toDateString(),
                    'due_date' => now()->addDays(30)->toDateString(),
                    'budget_cents' => 180000,
                ]
            );

            Task::firstOrCreate(
                [
                    'project_id' => $project->id,
                    'title' => 'Discovery call + requirements',
                ],
                [
                    'description' => 'Align scope, pages, and success metrics.',
                    'status' => 'done',
                    'priority' => 1,
                    'due_date' => now()->subDays(3)->toDateString(),
                    'completed_at' => now()->subDays(2),
                    'assigned_to_user_id' => $staff->id,
                    'created_by_user_id' => $admin->id,
                ]
            );

            Task::firstOrCreate(
                [
                    'project_id' => $project->id,
                    'title' => 'Wireframes',
                ],
                [
                    'description' => 'Home, pricing, case study template, contact.',
                    'status' => 'in_progress',
                    'priority' => 2,
                    'due_date' => now()->addDays(5)->toDateString(),
                    'assigned_to_user_id' => $staff->id,
                    'created_by_user_id' => $admin->id,
                ]
            );

            $invoice = Invoice::firstOrCreate(
                ['number' => 'INV-00001'],
                [
                    'client_id' => $acme->id,
                    'project_id' => $project->id,
                    'status' => 'sent',
                    'issued_date' => now()->subDays(1)->toDateString(),
                    'due_date' => now()->addDays(14)->toDateString(),
                    'currency_code' => 'USD',
                    'subtotal_cents' => 170000,
                    'tax_cents' => 0,
                    'total_cents' => 170000,
                    'notes' => 'Thank you for your business.',
                    'sent_at' => now()->subHours(10),
                ]
            );

            if ($invoice->lines()->count() === 0) {
                $invoice->lines()->createMany([
                    [
                        'position' => 1,
                        'description' => 'Discovery & planning',
                        'quantity' => 1,
                        'unit_price_cents' => 50000,
                        'line_total_cents' => 50000,
                    ],
                    [
                        'position' => 2,
                        'description' => 'UI design (Figma)',
                        'quantity' => 1,
                        'unit_price_cents' => 120000,
                        'line_total_cents' => 120000,
                    ],
                ]);
            }

            // Payments
            if ($invoice->payments()->count() === 0) {
                $invoice->payments()->create([
                    'created_by_user_id' => $admin->id,
                    'amount_cents' => 50000,
                    'currency_code' => 'USD',
                    'method' => 'bank_transfer',
                    'reference' => 'DEMO-0001',
                    'paid_date' => now()->toDateString(),
                    'notes' => 'Partial payment (demo).',
                ]);
            }

            // Proposals
            $proposal = Proposal::firstOrCreate(
                ['number' => 'PRO-00001'],
                [
                    'client_id' => $acme->id,
                    'project_id' => $project->id,
                    'created_by_user_id' => $admin->id,
                    'status' => 'sent',
                    'issued_date' => now()->subDays(2)->toDateString(),
                    'valid_until' => now()->addDays(12)->toDateString(),
                    'currency_code' => 'USD',
                    'subtotal_cents' => 120000,
                    'tax_cents' => 0,
                    'total_cents' => 120000,
                    'notes' => 'Proposal for phase 2.',
                    'sent_at' => now()->subDays(2),
                ]
            );

            if ($proposal->lines()->count() === 0) {
                ProposalLine::insert([
                    [
                        'proposal_id' => $proposal->id,
                        'position' => 1,
                        'description' => 'Landing page design + responsive',
                        'quantity' => 1,
                        'unit_price_cents' => 80000,
                        'line_total_cents' => 80000,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ],
                    [
                        'proposal_id' => $proposal->id,
                        'position' => 2,
                        'description' => 'Copy refresh + content migration',
                        'quantity' => 1,
                        'unit_price_cents' => 40000,
                        'line_total_cents' => 40000,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ],
                ]);
            }

            // Recurring invoice templates
            $recurring = RecurringInvoice::firstOrCreate(
                ['client_id' => $acme->id, 'title' => 'Monthly Maintenance'],
                [
                    'project_id' => $project->id,
                    'status' => 'active',
                    'interval_unit' => 'month',
                    'interval_count' => 1,
                    'next_run_date' => now()->addDays(7)->toDateString(),
                    'last_run_date' => null,
                    'due_days' => 7,
                    'currency_code' => 'USD',
                    'tax_cents' => 0,
                    'notes' => 'Monthly website maintenance retainer.',
                ]
            );

            if ($recurring->lines()->count() === 0) {
                RecurringInvoiceLine::insert([
                    [
                        'recurring_invoice_id' => $recurring->id,
                        'position' => 1,
                        'description' => 'Maintenance retainer',
                        'quantity' => 1,
                        'unit_price_cents' => 45000,
                        'line_total_cents' => 45000,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ],
                ]);
            }

            // Time entries
            TimeEntry::firstOrCreate(
                [
                    'project_id' => $project->id,
                    'user_id' => $staff->id,
                    'work_date' => now()->subDays(1)->toDateString(),
                    'description' => 'Wireframes iteration',
                ],
                [
                    'task_id' => null,
                    'duration_minutes' => 180,
                    'billable' => true,
                    'hourly_rate_cents' => 15000,
                ]
            );

            // Expenses
            $expense = \App\Models\Expense::firstOrCreate(
                [
                    'project_id' => $project->id,
                    'expense_date' => now()->subDays(1)->toDateString(),
                    'description' => 'Stock photos',
                ],
                [
                    'created_by_user_id' => $staff->id,
                    'amount_cents' => 4999,
                    'currency_code' => 'USD',
                    'billable' => true,
                ]
            );

            if (! $expense->receipt_path) {
                $receiptName = 'demo-receipt.txt';
                $receiptPath = 'private/expenses/'.(string) Str::uuid().'_'.$receiptName;
                Storage::put($receiptPath, "Demo receipt file for seeding.\n");

                $expense->update([
                    'receipt_path' => $receiptPath,
                    'receipt_name' => $receiptName,
                ]);
            }

            // Deliverables (published to portal)
            $deliverable = Deliverable::firstOrCreate(
                ['project_id' => $project->id, 'title' => 'Homepage Mockup'],
                [
                    'created_by_user_id' => $staff->id,
                    'description' => "Please review the homepage mockup.\nApprove or reject in the client portal.",
                    'status' => 'waiting_approval',
                    'due_date' => now()->addDays(3)->toDateString(),
                    'published_at' => now()->subHours(2),
                ]
            );

            if ($deliverable->files()->count() === 0) {
                $fileName = 'homepage-mockup.txt';
                $path = 'private/deliverables/'.$deliverable->id.'/'.(string) Str::uuid().'_'.$fileName;
                Storage::put($path, "Demo deliverable file.\nReplace with your own uploads.\n");

                DeliverableFile::create([
                    'deliverable_id' => $deliverable->id,
                    'uploaded_by_user_id' => $staff->id,
                    'path' => $path,
                    'original_name' => $fileName,
                    'mime_type' => 'text/plain',
                    'size_bytes' => (int) Storage::size($path),
                ]);
            }

            // Tickets
            $ticket = Ticket::firstOrCreate(
                ['client_id' => $acme->id, 'subject' => 'Question about timeline'],
                [
                    'project_id' => $project->id,
                    'created_by_user_id' => $clientUser->id,
                    'status' => 'open',
                    'priority' => 2,
                    'last_reply_at' => now()->subHours(3),
                ]
            );

            if ($ticket->messages()->count() === 0) {
                TicketMessage::create([
                    'ticket_id' => $ticket->id,
                    'user_id' => $clientUser->id,
                    'message' => 'Hi team, can you confirm the next milestone date?',
                ]);

                TicketMessage::create([
                    'ticket_id' => $ticket->id,
                    'user_id' => $staff->id,
                    'message' => 'Sure. Next milestone is wireframes by Friday.',
                ]);
            }

            // Internal comments (demo)
            if ($invoice->comments()->count() === 0) {
                Comment::create([
                    'commentable_type' => Invoice::class,
                    'commentable_id' => $invoice->id,
                    'user_id' => $admin->id,
                    'is_internal' => true,
                    'body' => 'Demo note: follow up with client after partial payment.',
                ]);
            }
        });
    }
}
