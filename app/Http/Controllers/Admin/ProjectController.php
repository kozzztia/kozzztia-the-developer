<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProjectRequest;
use App\Models\Project;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class ProjectController extends Controller
{
    public function index(): View
    {
        return view('admin.projects.index', [
            'projects' => Project::with('technologies')->orderBy('sort')->orderBy('id')->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.projects.form', [
            'project' => new Project(['is_published' => true, 'sort' => Project::max('sort') + 10]),
        ]);
    }

    public function store(ProjectRequest $request): RedirectResponse
    {
        return $this->save($request, new Project, 'Проєкт додано.');
    }

    public function edit(Project $project): View
    {
        return view('admin.projects.form', ['project' => $project]);
    }

    public function update(ProjectRequest $request, Project $project): RedirectResponse
    {
        return $this->save($request, $project, 'Зміни збережено.');
    }

    public function destroy(Project $project): RedirectResponse
    {
        $this->deleteUpload($project->image);
        $project->delete();

        return redirect()->route('admin.projects.index')->with('status', 'Проєкт видалено.');
    }

    private function save(ProjectRequest $request, Project $project, string $status): RedirectResponse
    {
        $project->fill($request->projectData());

        if ($file = $request->file('image')) {
            $name = $project->slug.'-'.Str::lower(Str::random(6)).'.'.$file->extension();
            $file->move(config('site.uploads_path'), $name);
            $this->deleteUpload($project->getOriginal('image'));
            $project->image = 'uploads/projects/'.$name;
        }

        $project->save();
        $project->syncTechnologies($request->technologies());

        return redirect()->route('admin.projects.index')->with('status', $status);
    }

    /** Видаляє лише те, що завантажили з адмінки, а не картинки з assets. */
    private function deleteUpload(?string $image): void
    {
        if ($image && str_starts_with($image, 'uploads/projects/')) {
            File::delete(config('site.uploads_path').'/'.basename($image));
        }
    }
}
