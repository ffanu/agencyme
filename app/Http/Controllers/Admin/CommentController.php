<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Comment;
use App\Models\Deliverable;
use App\Models\Invoice;
use App\Models\Project;
use App\Models\Proposal;
use App\Models\Ticket;
use App\Support\ActivityLog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CommentController extends Controller
{
    /**
     * @var array<string, class-string<\Illuminate\Database\Eloquent\Model>>
     */
    private const COMMENTABLES = [
        'invoice' => Invoice::class,
        'proposal' => Proposal::class,
        'project' => Project::class,
        'ticket' => Ticket::class,
        'deliverable' => Deliverable::class,
    ];

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'commentable_type' => ['required', 'string', Rule::in(array_keys(self::COMMENTABLES))],
            'commentable_id' => ['required', 'integer', 'min:1'],
            'body' => ['required', 'string', 'max:5000'],
            'is_internal' => ['nullable', 'boolean'],
        ]);

        $modelClass = self::COMMENTABLES[$data['commentable_type']];
        $commentable = $modelClass::query()->findOrFail($data['commentable_id']);

        Comment::query()->create([
            'commentable_type' => $modelClass,
            'commentable_id' => $commentable->getKey(),
            'user_id' => $request->user()->id,
            'is_internal' => (bool) ($data['is_internal'] ?? true),
            'body' => $data['body'],
        ]);

        ActivityLog::add('comment.created', $commentable);

        return back()->with('success', 'Comment added.');
    }

    public function destroy(Comment $comment): RedirectResponse
    {
        $commentable = $comment->commentable;
        $comment->delete();

        ActivityLog::add('comment.deleted', $commentable);

        return back()->with('success', 'Comment deleted.');
    }
}
