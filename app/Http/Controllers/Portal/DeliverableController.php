<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Models\Deliverable;
use App\Models\DeliverableApproval;
use App\Models\DeliverableFile;
use App\Support\ActivityLog;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DeliverableController extends Controller
{
    public function show(string $deliverable): View
    {
        $user = request()->user();

        $deliverableModel = Deliverable::with(['project', 'files', 'approvals.user'])
            ->whereHas('project', fn ($q) => $q->where('client_id', $user->client_id))
            ->whereNotNull('published_at')
            ->findOrFail($deliverable);

        return view('portal.deliverables.show', [
            'deliverable' => $deliverableModel,
        ]);
    }

    public function approve(Request $request, string $deliverable): RedirectResponse
    {
        $user = $request->user();

        $deliverableModel = Deliverable::query()
            ->whereHas('project', fn ($q) => $q->where('client_id', $user->client_id))
            ->whereNotNull('published_at')
            ->findOrFail($deliverable);

        if ($deliverableModel->status !== 'waiting_approval') {
            return back()->with('success', 'This deliverable cannot be approved right now.');
        }

        $data = $request->validate([
            'notes' => ['nullable', 'string', 'max:2000'],
        ]);

        DeliverableApproval::query()->updateOrCreate(
            [
                'deliverable_id' => $deliverableModel->id,
                'user_id' => $user->id,
            ],
            [
                'status' => 'approved',
                'notes' => $data['notes'] ?? null,
                'decided_at' => now(),
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ],
        );

        $deliverableModel->update([
            'status' => 'approved',
        ]);

        ActivityLog::add('deliverable.approved', $deliverableModel);

        return redirect()
            ->route('portal.deliverables.show', $deliverableModel)
            ->with('success', 'Deliverable approved.');
    }

    public function reject(Request $request, string $deliverable): RedirectResponse
    {
        $user = $request->user();

        $deliverableModel = Deliverable::query()
            ->whereHas('project', fn ($q) => $q->where('client_id', $user->client_id))
            ->whereNotNull('published_at')
            ->findOrFail($deliverable);

        if ($deliverableModel->status !== 'waiting_approval') {
            return back()->with('success', 'This deliverable cannot be rejected right now.');
        }

        $data = $request->validate([
            'notes' => ['nullable', 'string', 'max:2000'],
        ]);

        DeliverableApproval::query()->updateOrCreate(
            [
                'deliverable_id' => $deliverableModel->id,
                'user_id' => $user->id,
            ],
            [
                'status' => 'rejected',
                'notes' => $data['notes'] ?? null,
                'decided_at' => now(),
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ],
        );

        $deliverableModel->update([
            'status' => 'rejected',
        ]);

        ActivityLog::add('deliverable.rejected', $deliverableModel);

        return redirect()
            ->route('portal.deliverables.show', $deliverableModel)
            ->with('success', 'Deliverable rejected.');
    }

    public function downloadFile(string $deliverable, string $deliverableFile)
    {
        $user = request()->user();

        $deliverableModel = Deliverable::query()
            ->whereHas('project', fn ($q) => $q->where('client_id', $user->client_id))
            ->whereNotNull('published_at')
            ->findOrFail($deliverable);

        $file = DeliverableFile::query()
            ->where('deliverable_id', $deliverableModel->id)
            ->findOrFail($deliverableFile);

        return Storage::download($file->path, $file->original_name);
    }

    public function previewFile(string $deliverable, string $deliverableFile)
    {
        $user = request()->user();

        $deliverableModel = Deliverable::query()
            ->whereHas('project', fn ($q) => $q->where('client_id', $user->client_id))
            ->whereNotNull('published_at')
            ->findOrFail($deliverable);

        $file = DeliverableFile::query()
            ->where('deliverable_id', $deliverableModel->id)
            ->findOrFail($deliverableFile);

        $mime = $file->mime_type ?: Storage::mimeType($file->path);

        $isPreviewable = is_string($mime)
            && (str_starts_with($mime, 'image/') || $mime === 'application/pdf');

        if (! $isPreviewable) {
            abort(404);
        }

        return Storage::response($file->path, null, [
            'Content-Type' => $mime,
            'Content-Disposition' => 'inline; filename="'.addslashes($file->original_name).'"',
        ]);
    }
}
