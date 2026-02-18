@extends('layouts.admin')

@section('title', 'Settings')
@section('subtitle', 'System configuration (USD only)')

@section('content')
    <form method="POST" action="{{ route('admin.settings.update') }}" class="max-w-3xl space-y-6">
        @csrf
        @method('PUT')

        <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            <div class="text-sm font-semibold">Company</div>

            <div class="mt-4 space-y-4">
                <div>
                    <label class="text-xs font-semibold uppercase tracking-wide text-slate-500">Company Name</label>
                    <input type="text" name="company_name" value="{{ old('company_name', $settings['company_name']) }}" class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2 text-sm shadow-sm" />
                    @error('company_name')
                        <div class="mt-1 text-xs text-rose-700">{{ $message }}</div>
                    @enderror
                </div>

                <div>
                    <label class="text-xs font-semibold uppercase tracking-wide text-slate-500">Company Address</label>
                    <textarea name="company_address" rows="4" class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2 text-sm shadow-sm">{{ old('company_address', $settings['company_address']) }}</textarea>
                    @error('company_address')
                        <div class="mt-1 text-xs text-rose-700">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>

        <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            <div class="text-sm font-semibold">Invoices</div>
            <div class="mt-1 text-sm text-slate-500">Invoice numbers are auto-generated with prefix + padded number.</div>

            <div class="mt-4 grid gap-4 md:grid-cols-3">
                <div>
                    <label class="text-xs font-semibold uppercase tracking-wide text-slate-500">Prefix</label>
                    <input type="text" name="invoice_prefix" value="{{ old('invoice_prefix', $settings['invoice_prefix']) }}" class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2 text-sm shadow-sm" />
                    @error('invoice_prefix')
                        <div class="mt-1 text-xs text-rose-700">{{ $message }}</div>
                    @enderror
                </div>

                <div>
                    <label class="text-xs font-semibold uppercase tracking-wide text-slate-500">Padding</label>
                    <input type="number" min="1" max="10" name="invoice_padding" value="{{ old('invoice_padding', $settings['invoice_padding']) }}" class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2 text-sm shadow-sm" />
                    @error('invoice_padding')
                        <div class="mt-1 text-xs text-rose-700">{{ $message }}</div>
                    @enderror
                </div>

                <div>
                    <label class="text-xs font-semibold uppercase tracking-wide text-slate-500">Default Due Days</label>
                    <input type="number" min="0" max="365" name="invoice_due_days" value="{{ old('invoice_due_days', $settings['invoice_due_days']) }}" class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2 text-sm shadow-sm" />
                    @error('invoice_due_days')
                        <div class="mt-1 text-xs text-rose-700">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>

        <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            <div class="text-sm font-semibold">Proposals</div>
            <div class="mt-1 text-sm text-slate-500">Proposal numbers are auto-generated with prefix + padded number.</div>

            <div class="mt-4 grid gap-4 md:grid-cols-2">
                <div>
                    <label class="text-xs font-semibold uppercase tracking-wide text-slate-500">Prefix</label>
                    <input type="text" name="proposal_prefix" value="{{ old('proposal_prefix', $settings['proposal_prefix']) }}" class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2 text-sm shadow-sm" />
                    @error('proposal_prefix')
                        <div class="mt-1 text-xs text-rose-700">{{ $message }}</div>
                    @enderror
                </div>
                <div>
                    <label class="text-xs font-semibold uppercase tracking-wide text-slate-500">Padding</label>
                    <input type="number" min="1" max="10" name="proposal_padding" value="{{ old('proposal_padding', $settings['proposal_padding']) }}" class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2 text-sm shadow-sm" />
                    @error('proposal_padding')
                        <div class="mt-1 text-xs text-rose-700">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>

        <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            <div class="text-sm font-semibold">Time</div>

            <div class="mt-4">
                <label class="text-xs font-semibold uppercase tracking-wide text-slate-500">Default Hourly Rate (USD)</label>
                <input type="number" step="0.01" min="0" name="default_hourly_rate" value="{{ old('default_hourly_rate', $settings['default_hourly_rate']) }}" class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2 text-sm shadow-sm" />
                @error('default_hourly_rate')
                    <div class="mt-1 text-xs text-rose-700">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="flex items-center gap-2">
            <button type="submit" class="rounded-md bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-800">
                Save Settings
            </button>
        </div>
    </form>
@endsection

