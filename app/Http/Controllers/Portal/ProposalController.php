<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Models\Proposal;
use App\Support\ActivityLog;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ProposalController extends Controller
{
    public function index(): View
    {
        $user = request()->user();

        return view('portal.proposals.index', [
            'proposals' => Proposal::with('project')
                ->where('client_id', $user->client_id)
                ->latest()
                ->paginate(15),
        ]);
    }

    public function show(string $proposal): View
    {
        $user = request()->user();

        $proposalModel = Proposal::with(['project', 'lines'])
            ->where('client_id', $user->client_id)
            ->findOrFail($proposal);

        return view('portal.proposals.show', [
            'proposal' => $proposalModel,
        ]);
    }

    public function accept(Request $request, string $proposal): RedirectResponse
    {
        $user = $request->user();

        $proposalModel = Proposal::query()
            ->where('client_id', $user->client_id)
            ->findOrFail($proposal);

        if ($proposalModel->status !== 'sent') {
            return back()->with('success', 'This proposal cannot be accepted right now.');
        }

        if ($proposalModel->accepted_at || $proposalModel->declined_at) {
            return back()->with('success', 'This proposal is already decided.');
        }

        if ($proposalModel->valid_until && $proposalModel->valid_until->isPast()) {
            return back()->with('success', 'This proposal has expired.');
        }

        $proposalModel->update([
            'status' => 'accepted',
            'accepted_at' => now(),
            'declined_at' => null,
            'decided_ip' => $request->ip(),
            'decided_user_agent' => $request->userAgent(),
        ]);

        ActivityLog::add('proposal.accepted', $proposalModel);

        return redirect()
            ->route('portal.proposals.show', $proposalModel)
            ->with('success', 'Proposal accepted.');
    }

    public function decline(Request $request, string $proposal): RedirectResponse
    {
        $user = $request->user();

        $proposalModel = Proposal::query()
            ->where('client_id', $user->client_id)
            ->findOrFail($proposal);

        if ($proposalModel->status !== 'sent') {
            return back()->with('success', 'This proposal cannot be declined right now.');
        }

        if ($proposalModel->accepted_at || $proposalModel->declined_at) {
            return back()->with('success', 'This proposal is already decided.');
        }

        $proposalModel->update([
            'status' => 'declined',
            'declined_at' => now(),
            'accepted_at' => null,
            'decided_ip' => $request->ip(),
            'decided_user_agent' => $request->userAgent(),
        ]);

        ActivityLog::add('proposal.declined', $proposalModel);

        return redirect()
            ->route('portal.proposals.show', $proposalModel)
            ->with('success', 'Proposal declined.');
    }
}
