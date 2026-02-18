<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\Contracts\View\View;

class ProjectController extends Controller
{
    public function index(): View
    {
        $user = request()->user();

        return view('portal.projects.index', [
            'projects' => Project::where('client_id', $user->client_id)->latest()->paginate(15),
        ]);
    }

    public function show(string $project): View
    {
        $user = request()->user();

        $relations = [
            'tasks' => fn ($q) => $q->latest(),
        ];

        $canDeliverables = $user->portalCan('deliverables');
        if ($canDeliverables) {
            $relations['deliverables'] = fn ($q) => $q->whereNotNull('published_at')->latest();
        }

        $projectModel = Project::with($relations)
            ->where('client_id', $user->client_id)
            ->findOrFail($project);

        if (! $canDeliverables) {
            $projectModel->setRelation('deliverables', collect());
        }

        return view('portal.projects.show', [
            'project' => $projectModel,
        ]);
    }
}
