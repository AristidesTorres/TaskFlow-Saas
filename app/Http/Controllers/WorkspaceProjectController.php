<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Workspace;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;

class WorkspaceProjectController extends Controller
{
    public function store(Request $request, Workspace $workspace)
    {
        Gate::authorize('project.create', $workspace);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
        ]);

        $workspace->projects()->create([
            'name' => $data['name'],
            'slug' => $this->generateSlug($workspace, $data['name']),
            'description' => $data['description'] ?? null,
        ]);

        return back()->with('status', 'Proyecto creado correctamente.');
    }

    public function update(Request $request, Workspace $workspace, Project $project)
    {
        Gate::authorize('project.create', $workspace);
        $this->assertProjectBelongsToWorkspace($project, $workspace);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
        ]);

        $project->update([
            'name' => $data['name'],
            'description' => $data['description'] ?? null,
            'slug' => $this->generateSlug($workspace, $data['name'], $project->id),
        ]);

        return back()->with('status', 'Proyecto actualizado.');
    }

    public function destroy(Workspace $workspace, Project $project)
    {
        Gate::authorize('project.create', $workspace);
        $this->assertProjectBelongsToWorkspace($project, $workspace);

        $project->delete();

        return back()->with('status', 'Proyecto eliminado.');
    }

    protected function assertProjectBelongsToWorkspace(Project $project, Workspace $workspace): void
    {
        abort_unless($project->workspace_id === $workspace->id, 404);
    }

    protected function generateSlug(Workspace $workspace, string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name);
        $slug = $base;
        $i = 1;

        while (
            Project::where('workspace_id', $workspace->id)
                ->when($ignoreId, fn ($query) => $query->where('id', '!=', $ignoreId))
                ->where('slug', $slug)
                ->exists()
        ) {
            $slug = $base.'-'.$i;
            $i++;
        }

        return $slug;
    }
}
