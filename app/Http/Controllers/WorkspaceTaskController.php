<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Task;
use App\Models\Workspace;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;

class WorkspaceTaskController extends Controller
{
    public function index(Workspace $workspace)
    {
        $workspace->load([
            'projects' => fn ($query) => $query->orderBy('name'),
            'members' => fn ($query) => $query->orderBy('name'),
        ]);

        $statuses = $workspace->taskStatuses()
            ->with(['tasks' => function ($query) {
                $query->with(['assignee', 'project'])
                    ->orderBy('position')
                    ->orderBy('created_at');
            }])
            ->orderBy('position')
            ->get();

        return view('workspaces.board', [
            'workspace' => $workspace,
            'statuses' => $statuses,
        ]);
    }

    public function store(Request $request, Workspace $workspace)
    {
        Gate::authorize('workspace.manage', $workspace);

        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'task_status_id' => ['required', 'integer'],
            'project_id' => ['nullable', 'integer'],
            'assignee_id' => ['nullable', 'integer'],
        ]);

        $this->ensureStatusBelongsToWorkspace($workspace, $data['task_status_id']);
        $this->ensureProjectBelongsToWorkspace($workspace, $data['project_id'] ?? null);
        $this->ensureMemberBelongsToWorkspace($workspace, $data['assignee_id'] ?? null);

        $position = Task::where('task_status_id', $data['task_status_id'])->max('position') ?? 0;

        Task::create([
            'workspace_id' => $workspace->id,
            'project_id' => $data['project_id'] ?? null,
            'task_status_id' => $data['task_status_id'],
            'title' => $data['title'],
            'description' => $data['description'] ?? null,
            'assignee_id' => $data['assignee_id'] ?? null,
            'position' => $position + 1,
        ]);

        return back()->with('status', 'Tarea creada correctamente.');
    }

    public function update(Request $request, Workspace $workspace, Task $task)
    {
        $this->ensureTaskBelongsToWorkspace($workspace, $task);
        Gate::authorize('task.manage', $task);

        $data = $request->validate([
            'task_status_id' => ['required', 'integer'],
            'project_id' => ['nullable', 'integer'],
            'assignee_id' => ['nullable', 'integer'],
        ]);

        $this->ensureStatusBelongsToWorkspace($workspace, $data['task_status_id']);
        $this->ensureProjectBelongsToWorkspace($workspace, $data['project_id'] ?? null);
        $this->ensureMemberBelongsToWorkspace($workspace, $data['assignee_id'] ?? null);

        $task->update([
            'task_status_id' => $data['task_status_id'],
            'project_id' => array_key_exists('project_id', $data)
                ? $data['project_id']
                : $task->project_id,
            'assignee_id' => array_key_exists('assignee_id', $data)
                ? $data['assignee_id']
                : $task->assignee_id,
        ]);

        if ($request->wantsJson()) {
            return response()->json(['status' => 'ok']);
        }

        return back()->with('status', 'Tarea actualizada.');
    }

    public function reorder(Request $request, Workspace $workspace)
    {
        Gate::authorize('workspace.manage', $workspace);

        $data = $request->validate([
            'items' => ['required', 'array'],
            'items.*.task_id' => ['required', 'integer'],
            'items.*.task_status_id' => ['required', 'integer'],
            'items.*.position' => ['required', 'integer'],
        ]);

        $items = collect($data['items']);

        $taskIds = $items->pluck('task_id');
        $tasks = Task::whereIn('id', $taskIds)->get()->keyBy('id');

        foreach ($tasks as $task) {
            $this->ensureTaskBelongsToWorkspace($workspace, $task);
        }

        $statusIds = $items->pluck('task_status_id')->unique();
        foreach ($statusIds as $statusId) {
            $this->ensureStatusBelongsToWorkspace($workspace, $statusId);
        }

        DB::transaction(function () use ($items, $tasks) {
            $items->each(function ($item) use ($tasks) {
                $task = $tasks->get($item['task_id']);

                if (! $task) {
                    return;
                }

                $task->update([
                    'task_status_id' => $item['task_status_id'],
                    'position' => $item['position'],
                ]);
            });
        });

        return response()->json(['status' => 'ok']);
    }

    protected function ensureTaskBelongsToWorkspace(Workspace $workspace, Task $task): void
    {
        abort_unless($task->workspace_id === $workspace->id, 404);
    }

    protected function ensureStatusBelongsToWorkspace(Workspace $workspace, int $statusId): void
    {
        abort_unless($workspace->taskStatuses()->whereKey($statusId)->exists(), 422, 'El estado no pertenece al workspace.');
    }

    protected function ensureProjectBelongsToWorkspace(Workspace $workspace, ?int $projectId): void
    {
        if (! $projectId) {
            return;
        }

        abort_unless(
            Project::where('workspace_id', $workspace->id)->whereKey($projectId)->exists(),
            422,
            'El proyecto no pertenece al workspace.'
        );
    }

    protected function ensureMemberBelongsToWorkspace(Workspace $workspace, ?int $memberId): void
    {
        if (! $memberId) {
            return;
        }

        abort_unless(
            $workspace->members()->whereKey($memberId)->exists(),
            422,
            'El usuario no pertenece al workspace.'
        );
    }
}
