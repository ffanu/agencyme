<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Deliverable;
use App\Models\DeliverableFile;
use App\Support\ActivityLog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class DeliverableFileController extends Controller
{
    public function store(Request $request, Deliverable $deliverable): RedirectResponse
    {
        $data = $request->validate([
            'file' => ['required', 'file', 'max:10240'],
        ]);

        $file = $request->file('file');
        $originalName = $file->getClientOriginalName();
        $safeName = preg_replace('/[^A-Za-z0-9._-]/', '_', $originalName);

        $path = $file->storeAs(
            'private/deliverables/'.$deliverable->id,
            (string) Str::uuid().'_'.$safeName,
        );

        $nextVersion = ((int) DeliverableFile::query()
            ->where('deliverable_id', $deliverable->id)
            ->max('version')) + 1;

        DeliverableFile::create([
            'deliverable_id' => $deliverable->id,
            'version' => $nextVersion,
            'uploaded_by_user_id' => $request->user()->id,
            'path' => $path,
            'original_name' => $originalName,
            'mime_type' => $file->getClientMimeType(),
            'size_bytes' => (int) $file->getSize(),
        ]);

        if ($deliverable->status !== 'draft') {
            // New files are treated as a new version; reset approvals and require a fresh decision.
            $deliverable->approvals()->delete();
            $deliverable->update([
                'status' => 'waiting_approval',
                'published_at' => $deliverable->published_at ?? now(),
            ]);
        }

        ActivityLog::add('deliverable.file_uploaded', $deliverable);

        return redirect()
            ->route('admin.deliverables.show', $deliverable)
            ->with('success', 'File uploaded.');
    }

    public function preview(Deliverable $deliverable, DeliverableFile $deliverableFile)
    {
        if ((int) $deliverableFile->deliverable_id !== (int) $deliverable->id) {
            abort(404);
        }

        $mime = $deliverableFile->mime_type ?: Storage::mimeType($deliverableFile->path);

        $isPreviewable = is_string($mime)
            && (str_starts_with($mime, 'image/') || $mime === 'application/pdf');

        if (! $isPreviewable) {
            abort(404);
        }

        return Storage::response($deliverableFile->path, null, [
            'Content-Type' => $mime,
            'Content-Disposition' => 'inline; filename="'.addslashes($deliverableFile->original_name).'"',
        ]);
    }

    public function download(Deliverable $deliverable, DeliverableFile $deliverableFile)
    {
        if ((int) $deliverableFile->deliverable_id !== (int) $deliverable->id) {
            abort(404);
        }

        return Storage::download($deliverableFile->path, $deliverableFile->original_name);
    }

    public function destroy(Deliverable $deliverable, DeliverableFile $deliverableFile): RedirectResponse
    {
        if ((int) $deliverableFile->deliverable_id !== (int) $deliverable->id) {
            abort(404);
        }

        Storage::delete($deliverableFile->path);
        $deliverableFile->delete();

        ActivityLog::add('deliverable.file_deleted', $deliverable);

        return redirect()
            ->route('admin.deliverables.show', $deliverable)
            ->with('success', 'File deleted.');
    }
}
