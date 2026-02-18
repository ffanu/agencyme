<div class="rounded-xl border border-slate-200 bg-white shadow-sm">
    <div class="border-b border-slate-200 px-5 py-4">
        <div class="font-semibold">Internal Comments</div>
        <div class="text-sm text-slate-500">Visible to admin and staff only.</div>
    </div>

    <div class="space-y-4 p-5">
        <form method="POST" action="{{ route('admin.comments.store') }}">
            @csrf
            <input type="hidden" name="commentable_type" value="{{ $commentableType }}" />
            <input type="hidden" name="commentable_id" value="{{ $commentableId }}" />

            <div>
                <label class="text-xs font-semibold uppercase tracking-wide text-slate-500">Add a comment</label>
                <textarea
                    name="body"
                    rows="3"
                    class="mt-2 w-full rounded-md border border-slate-300 px-3 py-2 text-sm shadow-sm focus:border-slate-500 focus:outline-none focus:ring-2 focus:ring-slate-200"
                    placeholder="Write a note for the team..."
                >{{ old('body') }}</textarea>
                @error('body')
                    <div class="mt-1 text-xs text-rose-700">{{ $message }}</div>
                @enderror
            </div>

            <div class="flex flex-wrap items-center justify-between gap-3">
                <label class="inline-flex items-center gap-2 text-sm text-slate-700">
                    <input type="checkbox" name="is_internal" value="1" class="rounded border-slate-300 text-slate-900 focus:ring-slate-300" checked />
                    Internal
                </label>
                <button
                    type="submit"
                    class="rounded-md bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-800"
                >
                    Add Comment
                </button>
            </div>
        </form>

        <div class="space-y-3">
            @forelse ($comments as $comment)
                <div class="rounded-lg border border-slate-200 bg-slate-50 p-4">
                    <div class="flex flex-wrap items-center justify-between gap-2 text-xs text-slate-500">
                        <div>
                            <span class="font-medium text-slate-700">{{ $comment->user?->name ?: 'System' }}</span>
                            <span class="mx-2 text-slate-300">|</span>
                            {{ $comment->created_at?->toDayDateTimeString() }}
                        </div>

                        <form method="POST" action="{{ route('admin.comments.destroy', $comment) }}" onsubmit="return confirm('Delete this comment?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-xs font-semibold text-rose-700 hover:underline">Delete</button>
                        </form>
                    </div>

                    <div class="mt-2 whitespace-pre-line text-sm text-slate-700">{{ $comment->body }}</div>
                </div>
            @empty
                <div class="text-sm text-slate-600">No comments yet.</div>
            @endforelse
        </div>
    </div>
</div>

