<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Contracts\View\View;

class ProjectController extends Controller
{
    public function index(): View
    {
        $projects = Project::visible()->get();

        return view('pages.projects', [
            'projects' => $projects,
            'technologies' => $projects->flatMap->technologies->pluck('name')->unique()->sort()->values(),
        ]);
    }

    public function show(Project $project): View
    {
        abort_if(! $project->is_published || $project->is_placeholder, 404);

        return view('pages.project', [
            'project' => $project->load('technologies'),
            'others' => Project::visible()->real()->whereKeyNot($project->getKey())->take(4)->get(),
        ]);
    }
}
