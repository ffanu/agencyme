@if (config('demo.enabled'))
    <div class="mb-4 rounded-lg border border-amber-200 bg-amber-50 px-4 py-3 text-amber-900">
        <div class="font-semibold">Demo Mode</div>
        <div class="text-sm">
            Some actions may be disabled to protect the public demo (for example delete and file uploads).
        </div>
    </div>
@endif

@if (session('success'))
    <div class="mb-4 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-emerald-900">
        {{ session('success') }}
    </div>
@endif

@if (session('status'))
    <div class="mb-4 rounded-lg border border-sky-200 bg-sky-50 px-4 py-3 text-sky-900">
        {{ session('status') }}
    </div>
@endif

@if ($errors->any())
    <div class="mb-4 rounded-lg border border-rose-200 bg-rose-50 px-4 py-3 text-rose-900">
        <div class="font-semibold">Please fix the errors below.</div>
    </div>
@endif
