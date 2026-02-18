@extends('layouts.admin')

@section('title', 'Edit Client')
@section('subtitle', 'Update client details')

@section('content')
    <div class="max-w-3xl">
        <form method="POST" action="{{ route('admin.clients.update', $client) }}" class="space-y-5">
            @csrf
            @method('PUT')

            <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
                <div class="grid gap-5 sm:grid-cols-2">
                    <div class="sm:col-span-2">
                        <label class="text-sm font-semibold text-slate-800" for="name">Client Name</label>
                        <input
                            id="name"
                            name="name"
                            type="text"
                            value="{{ old('name', $client->name) }}"
                            class="mt-2 w-full rounded-md border-slate-300 shadow-sm focus:border-slate-900 focus:ring-slate-900"
                            required
                        />
                        @error('name')
                            <div class="mt-2 text-sm text-rose-700">{{ $message }}</div>
                        @enderror
                    </div>

                    <div>
                        <label class="text-sm font-semibold text-slate-800" for="contact_name">Contact Name</label>
                        <input
                            id="contact_name"
                            name="contact_name"
                            type="text"
                            value="{{ old('contact_name', $client->contact_name) }}"
                            class="mt-2 w-full rounded-md border-slate-300 shadow-sm focus:border-slate-900 focus:ring-slate-900"
                        />
                        @error('contact_name')
                            <div class="mt-2 text-sm text-rose-700">{{ $message }}</div>
                        @enderror
                    </div>

                    <div>
                        <label class="text-sm font-semibold text-slate-800" for="contact_email">Contact Email</label>
                        <input
                            id="contact_email"
                            name="contact_email"
                            type="email"
                            value="{{ old('contact_email', $client->contact_email) }}"
                            class="mt-2 w-full rounded-md border-slate-300 shadow-sm focus:border-slate-900 focus:ring-slate-900"
                        />
                        @error('contact_email')
                            <div class="mt-2 text-sm text-rose-700">{{ $message }}</div>
                        @enderror
                    </div>

                    <div>
                        <label class="text-sm font-semibold text-slate-800" for="contact_phone">Contact Phone</label>
                        <input
                            id="contact_phone"
                            name="contact_phone"
                            type="text"
                            value="{{ old('contact_phone', $client->contact_phone) }}"
                            class="mt-2 w-full rounded-md border-slate-300 shadow-sm focus:border-slate-900 focus:ring-slate-900"
                        />
                        @error('contact_phone')
                            <div class="mt-2 text-sm text-rose-700">{{ $message }}</div>
                        @enderror
                    </div>

                    <div>
                        <label class="text-sm font-semibold text-slate-800" for="status">Status</label>
                        <select
                            id="status"
                            name="status"
                            class="mt-2 w-full rounded-md border-slate-300 shadow-sm focus:border-slate-900 focus:ring-slate-900"
                            required
                        >
                            @php($status = old('status', $client->status))
                            <option value="active" @selected($status === 'active')>Active</option>
                            <option value="inactive" @selected($status === 'inactive')>Inactive</option>
                        </select>
                        @error('status')
                            <div class="mt-2 text-sm text-rose-700">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="sm:col-span-2">
                        <label class="text-sm font-semibold text-slate-800" for="address">Address</label>
                        <textarea
                            id="address"
                            name="address"
                            rows="3"
                            class="mt-2 w-full rounded-md border-slate-300 shadow-sm focus:border-slate-900 focus:ring-slate-900"
                        >{{ old('address', $client->address) }}</textarea>
                        @error('address')
                            <div class="mt-2 text-sm text-rose-700">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="sm:col-span-2">
                        <label class="text-sm font-semibold text-slate-800" for="notes">Notes</label>
                        <textarea
                            id="notes"
                            name="notes"
                            rows="4"
                            class="mt-2 w-full rounded-md border-slate-300 shadow-sm focus:border-slate-900 focus:ring-slate-900"
                        >{{ old('notes', $client->notes) }}</textarea>
                        @error('notes')
                            <div class="mt-2 text-sm text-rose-700">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="flex items-center gap-2">
                <button type="submit" class="rounded-md bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-800">
                    Save Changes
                </button>
                <a href="{{ route('admin.clients.show', $client) }}" class="rounded-md border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                    Cancel
                </a>
            </div>
        </form>
    </div>
@endsection

